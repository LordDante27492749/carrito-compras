<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::updateOrCreate(
    ['email' => 'admin@numeriq.com'],
    [
        'name' => 'Administrador Numeriq',
        'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
        'role' => 'admin'
    ]
);
echo "Usuario administrador creado: " . $user->email . "\n";
