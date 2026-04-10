<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PedidoItem extends Model
{
    use HasFactory;

    protected $table = 'pedido_items';
    protected $primaryKey = 'PK_PedidoItem';

    protected $fillable = [
        'FK_Pedido',
        'package_id',
        'FK_Tutoria',
        'FK_MaestroTema',
        'maestro_nombre',
        'tema_nombre',
        'dia',
        'hora_alumno',
        'hora_maestro',
        'duracion',
        'precio_unitario',
        'subtotal',
        'FK_TutorMateria'
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'FK_Pedido');
    }
}
