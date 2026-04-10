<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutor extends Model
{
    use HasFactory;

    protected $table = 'tutores';
    protected $primaryKey = 'PK_Tutor';

    protected $fillable = [
        'maestrosName',
        'status',
        'descripcion',
        'academic_diploma',
        'professional_degree',
        'academic_degree_highest',
        'teaching_methodology',
        'personal_values_bio',
        'rating_total',
        'is_numeriq_certified',
        'calificacion',
        'FK_Documento',
        'FK_Usuario',
        'tarifa_hora',
        'especialidades'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'FK_Usuario');
    }

    public function materias()
    {
        return $this->hasMany(TutorMateria::class, 'FK_Tutor');
    }
}
