<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/api/tutors', 'GET');
$response = $app->handle($request);

echo "Status: " . $response->getStatusCode() . "\n";
foreach ($response->headers->all() as $key => $values) {
    echo $key . ": " . implode(', ', $values) . "\n";
}
// echo "Content: " . $response->getContent() . "\n";
