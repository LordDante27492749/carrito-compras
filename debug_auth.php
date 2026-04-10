<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

echo "--- Diagnóstico de Usuario ---\n";
$email = 'admin@numeriq.com';
$password = 'admin123';

$user = User::where('email', $email)->first();

if (!$user) {
    echo "ERROR: El usuario $email NO existe en la base de datos.\n";
    // Intentar crearlo
    $user = User::create([
        'name' => 'Admin Numeriq',
        'email' => $email,
        'password' => Hash::make($password),
        'role' => 'admin'
    ]);
    echo "Usuario creado exitosamente.\n";
} else {
    echo "Usuario encontrado: " . $user->name . "\n";
    echo "Email: " . $user->email . "\n";
    echo "Hashed Password: " . $user->password . "\n";
    
    // Verificar manual
    if (Hash::check($password, $user->password)) {
        echo "VERIFICACIÓN MANUAL: La contraseña coincide.\n";
    } else {
        echo "VERIFICACIÓN MANUAL: ¡LA CONTRASEÑA NO COINCIDE! Reseteando...\n";
        $user->password = Hash::make($password);
        $user->save();
        echo "Contraseña reseteada a '$password'.\n";
    }
}

// Probar Auth::attempt ficticio (sin sesión)
if (Auth::once(['email' => $email, 'password' => $password])) {
    echo "AUTH::ATTEMPT: ¡Éxito! El sistema de autenticación de Laravel funciona.\n";
} else {
    echo "AUTH::ATTEMPT: Falló. Revisar configuraciones de Guard.\n";
}
