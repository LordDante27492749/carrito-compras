<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    // Intentar hacer lastName nullable
    DB::statement("ALTER TABLE users MODIFY COLUMN lastName VARCHAR(255) NULL");
    echo "Campo 'lastName' ahora es nullable.\n";
    
    // También por si acaso otros campos comunes
    DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) DEFAULT 'user'");
    echo "Campo 'role' ahora tiene valor por defecto 'user'.\n";
    
} catch (\Exception $e) {
    echo "Error al modificar la tabla: " . $e->getMessage() . "\n";
}
