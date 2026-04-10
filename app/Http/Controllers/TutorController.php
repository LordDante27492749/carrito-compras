<?php

namespace App\Http\Controllers;

use App\Models\Tutor;
use App\Models\Materia;
use App\Models\TutorMateria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TutorController extends Controller
{
    public function index()
    {
        $tutors = Tutor::with('materias.tema')->where('status', 'activo')->get();
        return response()->json($tutors);
    }

    public function store(Request $request)
    {
        $request->validate([
            'maestrosName' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'tarifa_hora' => 'required|numeric',
            'especialidades' => 'required|string',
            'FK_Tema' => 'required|exists:temas,PK_Tema'
        ]);

        return DB::transaction(function () use ($request) {
            $tutor = Tutor::create([
                'maestrosName' => $request->maestrosName,
                'status' => 'activo',
                'descripcion' => $request->descripcion,
                'tarifa_hora' => $request->tarifa_hora,
                'especialidades' => $request->especialidades,
                'rating_total' => 5.0
            ]);

            TutorMateria::create([
                'FK_Tutor' => $tutor->PK_Tutor,
                'FK_Tema' => $request->FK_Tema,
                'precio' => $request->tarifa_hora,
                'idioma' => 'Español',
                'status' => 'Activo'
            ]);

            return response()->json($tutor->load('materias.tema'), 201);
        });
    }

    public function show($id)
    {
        $tutor = Tutor::with('materias.tema')->findOrFail($id);
        return response()->json($tutor);
    }
}
