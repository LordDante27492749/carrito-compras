<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tutoria extends Model
{
    use HasFactory;

    protected $table = 'tutorias';
    protected $primaryKey = 'PK_Tutoria';

    protected $fillable = [
        'statusTutoria',
        'learning_goal',
        'horaInicio',
        'horaFin',
        'FK_DuracionGrado',
        'FK_Usuario',
        'FK_Descuento',
        'FK_Compra',
        'FK_TutorMateria',
        'FK_Encuesta',
        'FK_Reporte',
        'FK_Ticket',
        'FK_DiaTutoria',
        'Dia',
        'HoraMaestro',
        'HoraAlumno',
        'status',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
        'refund_amount',
        'refund_transaction_id',
        'was_rescheduled',
        'rescheduled_at',
        'original_dia',
        'original_hora_alumno',
        'original_hora_maestro',
        'is_credit_redemption',
        'related_credit_id',
        'group_session_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'FK_Usuario');
    }

    public function tutorMateria()
    {
        return $this->belongsTo(TutorMateria::class, 'FK_TutorMateria');
    }
}
