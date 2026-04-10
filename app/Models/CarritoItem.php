<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarritoItem extends Model
{
    use HasFactory;

    protected $table = 'carrito_items';
    protected $primaryKey = 'PK_CarritoItem';

    protected $fillable = [
        'FK_Carrito',
        'package_id',
        'FK_MaestroTema',
        'dia',
        'hora',
        'duracion',
        'precio_unitario',
        'subtotal',
        'FK_TutorMateria'
    ];

    public function carrito()
    {
        return $this->belongsTo(Carrito::class, 'FK_Carrito');
    }

    public function tutorMateria()
    {
        return $this->belongsTo(TutorMateria::class, 'FK_TutorMateria');
    }
}
