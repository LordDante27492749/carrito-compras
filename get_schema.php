<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

$columns = DB::select("DESCRIBE users");
file_put_contents('users_schema.json', json_encode($columns, JSON_PRETTY_PRINT));
echo "Esquema guardado en users_schema.json\n";
