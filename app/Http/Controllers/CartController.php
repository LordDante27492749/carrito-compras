<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\CarritoItem;
use App\Models\Cupon;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Tutoria;
use App\Models\TutorMateria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function getCart(Request $request)
    {
        $userId = $request->user()?->id;
        if (!$userId) {
             return response()->json(['items' => [], 'total' => 0, 'subtotal' => 0, 'descuento' => 0]);
        }
        $cart = Carrito::with('items.tutorMateria.tutor', 'items.tutorMateria.tema')
            ->firstOrCreate(
                ['FK_Usuario' => $userId],
                ['subtotal' => 0, 'descuento' => 0, 'total' => 0]
            );

        return response()->json($cart);
    }

    public function addToCart(Request $request)
    {
        $userId = $request->user()?->id;
        if (!$userId) {
            return response()->json(['message' => 'Debes iniciar sesión para agregar al carrito'], 401);
        }

        $request->validate([
            'tutor_materia_id' => 'required|exists:tutor_materia,PK_TutorMateria',
            'dia' => 'required|date',
            'hora' => 'required',
            'duracion' => 'required|integer'
        ]);

        $tutorMateria = TutorMateria::find($request->tutor_materia_id);
        $cart = Carrito::firstOrCreate(['FK_Usuario' => $userId]);

        $item = new CarritoItem([
            'FK_Carrito' => $cart->PK_Carrito,
            'FK_TutorMateria' => $tutorMateria->PK_TutorMateria,
            'FK_MaestroTema' => $tutorMateria->PK_TutorMateria, // En SQL parece ser lo mismo o relacionado
            'dia' => $request->dia,
            'hora' => $request->hora,
            'duracion' => $request->duracion,
            'precio_unitario' => $tutorMateria->precio,
            'subtotal' => $tutorMateria->precio * ($request->duracion / 60) // Asumiendo precio es por hora
        ]);

        $item->save();
        $this->updateCartTotals($cart);

        return response()->json(['message' => 'Tutoría agregada al carrito', 'cart' => $cart->load('items.tutorMateria.tutor', 'items.tutorMateria.tema')]);
    }

    public function removeItem($id)
    {
        $item = CarritoItem::findOrFail($id);
        $cart = $item->carrito;
        $item->delete();
        $this->updateCartTotals($cart);

        return response()->json(['message' => 'Item eliminado', 'cart' => $cart->load('items.tutorMateria.tutor', 'items.tutorMateria.tema')]);
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['codigo' => 'required']);
        $cupon = Cupon::where('codigo', $request->codigo)->where('activo', 1)->first();

        if (!$cupon) {
            return response()->json(['message' => 'Cupón no válido'], 422);
        }

        $userId = $request->user()->id;
        $cart = Carrito::where('FK_Usuario', $userId)->first();
        $cart->FK_Cupon = $cupon->PK_Cupon;
        
        if ($cupon->tipo == 'porcentaje') {
            $cart->descuento = $cart->subtotal * ($cupon->valor / 100);
        } else {
            $cart->descuento = $cupon->valor;
        }

        $cart->total = $cart->subtotal - $cart->descuento;
        $cart->save();

        $cart->load('items.tutorMateria.tutor', 'items.tutorMateria.tema');
        return response()->json(['message' => 'Cupón aplicado', 'cart' => $cart]);
    }

    public function checkout(Request $request)
    {
        $userId = $request->user()?->id;
        if (!$userId) {
            return response()->json(['message' => 'Debes iniciar sesión para comprar'], 401);
        }
        $cart = Carrito::with('items.tutorMateria.tutor')->where('FK_Usuario', $userId)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['message' => 'El carrito está vacío'], 422);
        }

        return DB::transaction(function () use ($cart, $userId) {
            // 1. Crear Pedido
            $pedido = Pedido::create([
                'FK_Usuario' => $userId,
                'numero_pedido' => 'PED-' . strtoupper(Str::random(8)),
                'subtotal' => $cart->subtotal,
                'descuento' => $cart->descuento,
                'total' => $cart->total,
                'codigo_cupon' => $cart->cupon->codigo ?? null,
                'estado' => 'pagado' // Simulamos pago exitoso
            ]);

            // 2. Crear PedidoItems y Tutorias
            foreach ($cart->items as $item) {
                $pedidoItem = PedidoItem::create([
                    'FK_Pedido' => $pedido->PK_Pedido,
                    'FK_MaestroTema' => $item->FK_MaestroTema,
                    'maestro_nombre' => $item->tutorMateria->tutor->maestrosName,
                    'tema_nombre' => $item->tutorMateria->tema->tema ?? 'Tutoría',
                    'dia' => $item->dia,
                    'hora_alumno' => $item->hora,
                    'duracion' => $item->duracion,
                    'precio_unitario' => $item->precio_unitario,
                    'subtotal' => $item->subtotal,
                    'FK_TutorMateria' => $item->FK_TutorMateria
                ]);

                Tutoria::create([
                    'FK_Usuario' => $userId,
                    'FK_TutorMateria' => $item->FK_TutorMateria,
                    'Dia' => $item->dia,
                    'HoraAlumno' => $item->hora,
                    'status' => 'confirmada',
                    'statusTutoria' => 'pendiente'
                ]);
            }

            // 3. Vaciar carrito
            $cart->items()->delete();
            $cart->update(['subtotal' => 0, 'descuento' => 0, 'total' => 0, 'FK_Cupon' => null]);

            return response()->json(['message' => 'Compra realizada con éxito', 'pedido' => $pedido]);
        });
    }

    private function updateCartTotals($cart)
    {
        $subtotal = $cart->items()->sum('subtotal');
        $cart->subtotal = $subtotal;
        
        // Recalcular descuento si hay cupón
        if ($cart->FK_Cupon) {
            $cupon = Cupon::find($cart->FK_Cupon);
            if ($cupon->tipo == 'porcentaje') {
                $cart->descuento = $subtotal * ($cupon->valor / 100);
            } else {
                $cart->descuento = $cupon->valor;
            }
        }

        $cart->total = $cart->subtotal - $cart->descuento;
        $cart->save();
    }
}
