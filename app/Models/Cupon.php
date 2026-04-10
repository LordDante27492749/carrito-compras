<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cupon extends Model
{
    use HasFactory;

    protected $table = 'cupones';
    protected $primaryKey = 'PK_Cupon';

    protected $fillable = [
        'codigo',
        'tipo',
        'valor',
        'usos_maximos',
        'usos_actuales',
        'monto_minimo',
        'fecha_inicio',
        'fecha_expiracion',
        'activo'
    ];
}
