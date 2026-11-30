@php
    require_once base_path('resources/views/productos/graficos_gd.php');
    $fondos = graficos_gd($estadisticas);
@endphp

<h3>1. Barras: Top 10 productos por precio</h3>
<img src="{{ $fondos['barras'] }}" width="660" height="260">

<h3>2. Polígono de frecuencias: productos por rango de precio</h3>
<img src="{{ $fondos['poligono'] }}" width="660" height="240">

<h3>3. Torta: distribución de productos por usuario</h3>
<img src="{{ $fondos['torta'] }}" width="480" height="300">

<h3>4. Líneas: precio promedio por mes de creación</h3>
<img src="{{ $fondos['lineas'] }}" width="660" height="240">

