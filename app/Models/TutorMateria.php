<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TutorMateria extends Model
{
    use HasFactory;

    protected $table = 'tutor_materia';
    protected $primaryKey = 'PK_TutorMateria';

    protected $fillable = [
        'precio',
        'idioma',
        'status',
        'FK_Tutor',
        'FK_TypeTutoria',
        'FK_Tema'
    ];

    public function tutor()
    {
        return $this->belongsTo(Tutor::class, 'FK_Tutor');
    }

    public function tema()
    {
        return $this->belongsTo(Tema::class, 'FK_Tema');
    }
}
