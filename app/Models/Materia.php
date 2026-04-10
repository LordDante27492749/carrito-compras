<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    use HasFactory;

    protected $table = 'materias';
    protected $primaryKey = 'PK_Materia';

    protected $fillable = [
        'materia',
        'descripcion',
        'FK_Nivel',
        'FK_Categoria'
    ];

    public function temas()
    {
        return $this->hasMany(TemaMateria::class, 'FK_Materia');
    }
}
