<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$routes = Route::getRoutes();
foreach ($routes as $route) {
    echo $route->methods()[0] . " | " . $route->uri() . " | " . $route->getName() . "\n";
}
