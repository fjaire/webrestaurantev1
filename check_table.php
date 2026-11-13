<?php

use Illuminate\Contracts\Console\Kernel;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

echo Schema::hasColumn('productos', 'created_at') ? 'con timestamps' : 'sin timestamps';
echo PHP_EOL;
$row = DB::selectOne('SHOW CREATE TABLE productos');
echo $row->{'Create Table'};
echo PHP_EOL;
