<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    use HasFactory;

    protected $table = 'carritos';
    protected $primaryKey = 'PK_Carrito';

    protected $fillable = [
        'FK_Usuario',
        'FK_Cupon',
        'subtotal',
        'descuento',
        'total'
    ];

    public function items()
    {
        return $this->hasMany(CarritoItem::class, 'FK_Carrito');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'FK_Usuario');
    }

    public function cupon()
    {
        return $this->belongsTo(Cupon::class, 'FK_Cupon');
    }
}
