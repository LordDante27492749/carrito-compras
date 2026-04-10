<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';
    protected $primaryKey = 'PK_Pedido';

    protected $fillable = [
        'FK_Usuario',
        'numero_pedido',
        'subtotal',
        'descuento',
        'total',
        'codigo_cupon',
        'estado',
        'metodo_pago',
        'transaction_id',
        'fecha_pago'
    ];

    public function items()
    {
        return $this->hasMany(PedidoItem::class, 'FK_Pedido');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'FK_Usuario');
    }
}
