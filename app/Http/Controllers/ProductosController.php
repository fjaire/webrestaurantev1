<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ProductosController extends Controller
{
    public function crear()
    {
        return view('productos.crear');
    }

    public function leer()
    {
        $buscar = request('buscar');

        $productos = Producto::latest('created_at')
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'like', '%'.$buscar.'%')
                        ->orWhere('descripcion', 'like', '%'.$buscar.'%')
                        ->orWhere('ingredientes', 'like', '%'.$buscar.'%');
                });
            })
            ->paginate(5)
            ->withQueryString();

        return view('productos.leer', compact('productos'));
    }

    public function reportePdf()
    {
        $buscar = request('buscar');

        $productos = Producto::latest('created_at')
            ->when($buscar, function ($query) use ($buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'like', '%'.$buscar.'%')
                        ->orWhere('descripcion', 'like', '%'.$buscar.'%')
                        ->orWhere('ingredientes', 'like', '%'.$buscar.'%');
                });
            })
            ->get();

        // Preparar datos para los gráficos estadísticos
        $estadisticas = $this->calcularEstadisticas($productos);

        $pdf = Pdf::loadView('productos.pdf', compact('productos', 'estadisticas'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('reporte-productos.pdf');
    }

    private function calcularEstadisticas($productos)
    {
        // 1) Barras: precio por producto (los 10 más caros)
        $barras = $productos->sortByDesc('precio')->take(10)
            ->map(fn ($p) => ['etiqueta' => $p->nombre, 'valor' => (float) $p->precio])
            ->values();

        // 2) Polígono de frecuencias: distribución de productos por rango de precio
        $rangos = [
            ['etiqueta' => '0-10', 'min' => 0, 'max' => 10],
            ['etiqueta' => '10-25', 'min' => 10, 'max' => 25],
            ['etiqueta' => '25-50', 'min' => 25, 'max' => 50],
            ['etiqueta' => '50-100', 'min' => 50, 'max' => 100],
            ['etiqueta' => '100+', 'min' => 100, 'max' => PHP_FLOAT_MAX],
        ];
        $poligono = collect($rangos)->map(function ($r) use ($productos) {
            $r['valor'] = $productos->where('precio', '>=', $r['min'])
                ->where('precio', '<', $r['max'])->count();

            return collect($r)->only(['etiqueta', 'valor']);
        })->values();

        // 3) Torta: distribución de productos por usuario (fk_usuario_id)
        $torta = $productos->groupBy('fk_usuario_id')
            ->map(fn ($grupo, $usuario) => [
                'etiqueta' => 'Usuario '.$usuario,
                'valor' => $grupo->count(),
            ])
            ->values();

        // 4) Líneas: precio promedio por mes de creación
        $lineas = $productos->groupBy(fn ($p) => optional($p->created_at)->format('Y-m'))
            ->sortKeys()
            ->map(fn ($grupo, $mes) => [
                'etiqueta' => $mes,
                'valor' => round($grupo->avg('precio'), 2),
            ])
            ->values();

        return [
            'barras' => $barras,
            'poligono' => $poligono,
            'torta' => $torta,
            'lineas' => $lineas,
        ];
    }

    public function eliminar()
    {
        $productos = Producto::all();

        return view('productos.eliminar', compact('productos'));
    }

    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'descuento' => 'nullable|integer|min:0|max:100',
            'iva' => 'required|integer|min:0|max:100',
            'ruta_imagen' => 'required|string|max:255',
            'ingredientes' => 'required|string|max:1000',
            'created_at' => 'required|date',
            'fk_usuario_id' => 'required|exists:users,id',
        ]);

        $producto->update($request->all());

        return redirect()->back()->with('success', 'Producto actualizado con exito!');

    }

    public function store(Request $request)
    {
        // Validar los datos recibidos
        $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'descuento' => 'nullable|integer|min:0|max:100',
            'iva' => 'required|integer|min:0|max:100',
            'ruta_imagen' => 'required|string|max:255',
            'ingredientes' => 'required|string|max:1000',
            'created_at' => 'required|date',
            'fk_usuario_id' => 'required|exists:users,id',
        ]);

        // Crear una instancia del modelo
        $producto = new Producto;

        // Asignar los valores
        $producto->nombre = $request->nombre;
        $producto->descripcion = $request->descripcion;
        $producto->precio = $request->precio;
        $producto->descuento = $request->descuento ?? 0;
        $producto->iva = $request->iva;
        $producto->ruta_imagen = $request->ruta_imagen;
        $producto->ingredientes = $request->ingredientes;
        $producto->created_at = $request->created_at;
        $producto->fk_usuario_id = $request->fk_usuario_id;

        // Guardar el producto
        $producto->save();

        // Retornar respuesta
        return redirect()->back()->with('success', 'Producto creado con exito!');

    }

    public function destroy(Request $request)
    {
        $Id = $request->input('IdProducto');
        $libro = Producto::find($Id);
        if ($libro) {
            $libro->delete();

            return redirect()->back()->with('success', 'Producto borrado con éxito!');
        } else {
            return redirect()->back()->with('error', 'Producto no encontrado');

        }
    }
}
