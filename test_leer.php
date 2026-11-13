<?php

use App\Http\Controllers\ProductosController;
use App\Models\Producto;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$c = app()->make(ProductosController::class);
$resp = $c->leer();
echo 'OK - vista: '.$resp->getName().' | productos: '.Producto::count().PHP_EOL;
$html = $resp->render();
echo 'Render OK ('.strlen($html).' caracteres)'.PHP_EOL;
