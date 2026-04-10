<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$tutors = \App\Models\Tutor::with('materias.tema')->where('status', 'activo')->get();
echo json_encode($tutors, JSON_PRETTY_PRINT);
