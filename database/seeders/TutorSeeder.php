<?php

namespace Database\Seeders;

use App\Models\Tutor;
use App\Models\Tema;
use App\Models\TutorMateria;
use App\Models\User;
use App\Models\Cupon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TutorSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear Temas
        $temas = [
            ['tema' => 'Álgebra Avanzada', 'descripcion' => 'Resolución de ecuaciones complejas y matrices.'],
            ['tema' => 'Física Cuántica', 'descripcion' => 'Introducción a la mecánica cuántica.'],
            ['tema' => 'React & Next.js', 'descripcion' => 'Desarrollo web moderno con framewokrs.']
        ];

        foreach ($temas as $t) {
            Tema::create($t);
        }

        // 2. Crear Tutores (con usuarios asociados si es necesario, o solo tutores)
        $tutores = [
            [
                'maestrosName' => 'Dr. Alejandro García',
                'status' => 'activo',
                'descripcion' => 'Físico puro con 10 años de experiencia enseñando ciencias exactas.',
                'tarifa_hora' => 350.00,
                'especialidades' => 'Física y Matemáticas'
            ],
            [
                'maestrosName' => 'Ing. Sofía Martínez',
                'status' => 'activo',
                'descripcion' => 'Desarrolladora Fullstack apasionada por enseñar las últimas tecnologías web.',
                'tarifa_hora' => 450.00,
                'especialidades' => 'Informatica'
            ],
            [
                'maestrosName' => 'Mtra. Elena Ruiz',
                'status' => 'activo',
                'descripcion' => 'Experta en educación secundaria y preparatoria para regularización.',
                'tarifa_hora' => 280.00,
                'especialidades' => 'Matemáticas'
            ]
        ];

        foreach ($tutores as $t) {
            $tutor = Tutor::create($t);
            
            // Asignar una materia/tema al azar
            TutorMateria::create([
                'FK_Tutor' => $tutor->PK_Tutor,
                'FK_Tema' => rand(1, 3),
                'precio' => $t['tarifa_hora'],
                'idioma' => 'Español',
                'status' => 'Activo'
            ]);
        }

        // 3. Crear Cupón de prueba
        Cupon::create([
            'codigo' => 'PROMO50',
            'tipo' => 'fijo',
            'valor' => 50.00,
            'usos_maximos' => 100,
            'usos_actuales' => 0,
            'activo' => 1
        ]);

        Cupon::create([
            'codigo' => 'DESC10',
            'tipo' => 'porcentaje',
            'valor' => 10.00,
            'usos_maximos' => 100,
            'usos_actuales' => 0,
            'activo' => 1
        ]);
    }
}
