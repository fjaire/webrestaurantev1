<?php

use App\Models\Producto;
use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

Producto::where('nombre', 'Pizza Margarita')->where('ruta_imagen', 'productos/pizza.jpg')->delete();
echo 'Registros de prueba eliminados. Total productos: '.Producto::count().PHP_EOL;
