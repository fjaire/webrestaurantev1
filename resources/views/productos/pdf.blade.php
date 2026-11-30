<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Reporte de Productos</title>
    <style>
        @page {
            margin: 25px 30px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #212529;
        }

        h2 {
            text-align: center;
            margin-bottom: 2px;
            font-size: 18px;
        }

        .fecha {
            text-align: center;
            color: #6c757d;
            margin-bottom: 16px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #adb5bd;
            padding: 5px 8px;
            text-align: left;
        }

        th {
            background-color: #212529;
            color: #fff;
            font-size: 10px;
            text-transform: uppercase;
        }

        tr:nth-child(even) td {
            background-color: #f8f9fa;
        }

        .totales {
            margin-top: 14px;
            width: 45%;
            float: right;
        }

        .totales td {
            border: none;
            padding: 2px 6px;
        }

        .totales .titulo {
            font-weight: bold;
        }

        h3 {
            font-size: 12px;
            margin: 10px 0 4px 0;
            color: #212529;
        }

        .graficos {
            display: block;
        }

        .grafico-item {
            margin-bottom: 6px;
        }
    </style>
</head>

<body>
    <h2>Reporte de Productos</h2>
    <p class="fecha">Generado el {{ now()->format('d/m/Y H:i') }} &mdash; Total: {{ $productos->count() }} producto(s)
    </p>

    @if ($productos->isEmpty())
        <p>No hay productos registrados.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Desc.</th>
                    <th>IVA</th>
                    <th>Imagen</th>
                    <th>Ingredientes</th>
                    <th>Fecha creación</th>
                    <th>Usuario</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>{{ $producto->descripcion }}</td>
                        <td>${{ number_format($producto->precio, 2) }}</td>
                        <td>{{ $producto->descuento }}%</td>
                        <td>{{ $producto->iva }}%</td>
                        <td>{{ $producto->ruta_imagen }}</td>
                        <td>{{ $producto->ingredientes }}</td>
                        <td>{{ optional($producto->created_at)->format('d/m/Y H:i') }}</td>
                        <td>{{ $producto->fk_usuario_id }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="totales">
            <tr>
                <td class="titulo">Valor total (sin descuento):</td>
                <td>${{ number_format($productos->sum('precio'), 2) }}</td>
            </tr>
            <tr>
                <td class="titulo">Descuento promedio:</td>
                <td>{{ round($productos->avg('descuento'), 2) }}%</td>
            </tr>
            <tr>
                <td class="titulo">IVA promedio:</td>
                <td>{{ round($productos->avg('iva'), 2) }}%</td>
            </tr>
        </table>

        <div style="page-break-before: always;"></div>

        <h2>Análisis Estadístico de Productos</h2>
        <p class="fecha">Gráficos generados a partir de {{ $productos->count() }} producto(s)</p>

        <div class="graficos">
            @include('productos.graficos')
        </div>
    @endif
</body>

</html>
