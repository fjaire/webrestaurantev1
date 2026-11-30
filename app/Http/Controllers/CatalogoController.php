<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class CatalogoController extends Controller
{
    /**
     * Resuelve la ruta de la imagen de un producto.
     * La BD guarda rutas locales del disco (ej. C:\frank\Imagenes\restaurante\ajiaco.png).
     * Si el archivo existe en disco se sirve por un endpoint de imagen;
     * si no, se devuelve una imagen placeholder SVG.
     */
    private function rutaImagen(Producto $producto): string
    {
        $ruta = $producto->ruta_imagen;

        if ($ruta && is_file($ruta)) {
            return route('catalogo.imagen', $producto->id);
        }

        // Placeholder SVG embebido
        return 'data:image/svg+xml;utf8,'.rawurlencode(
            '<svg xmlns="http://www.w3.org/2000/svg" width="400" height="260">'
            .'<rect width="100%" height="100%" fill="#e9ecef"/>'
            .'<text x="50%" y="50%" fill="#6c757d" font-family="sans-serif" font-size="20" '
            .'text-anchor="middle" dominant-baseline="middle">Sin imagen</text></svg>'
        );
    }

    /**
     * Vista del catálogo con filtro por categoría.
     * ?categoria=TODOS muestra todos los productos.
     */
    public function index(Request $request)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $seleccion = $request->query('categoria', 'TODOS');

        if ($seleccion !== 'TODOS' && ! $categorias->firstWhere('id', (int) $seleccion)) {
            $seleccion = 'TODOS';
        }

        $productos = Producto::with('categoria')
            ->orderBy('nombre')
            ->get()
            ->map(function (Producto $p) {
                return [
                    'id' => $p->id,
                    'nombre' => $p->nombre,
                    'descripcion' => $p->descripcion,
                    'precio' => (float) $p->precio,
                    'descuento' => (int) $p->descuento,
                    'iva' => (int) $p->iva,
                    'ingredientes' => $p->ingredientes,
                    'categoria' => $p->categoria?->nombre ?? 'Sin categoría',
                    'imagen' => $this->rutaImagen($p),
                ];
            });

        $totalTodos = $productos->count();

        if ($seleccion !== 'TODOS') {
            $productos = $productos->where('categoria', $categorias->firstWhere('id', (int) $seleccion)?->nombre)->values();
        }

        // Paginación (12 productos por página) conservando el filtro de categoría
        $pagina = Paginator::resolveCurrentPage();
        $porPagina = 12;

        $productos = new LengthAwarePaginator(
            $productos->forPage($pagina, $porPagina)->values(),
            $productos->count(),
            $porPagina,
            $pagina,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => $seleccion !== 'TODOS' ? ['categoria' => $seleccion] : [],
            ]
        );

        return view('catalogo.index', compact('categorias', 'seleccion', 'productos', 'totalTodos'));
    }

    /**
     * Endpoint API: catálogo (opcionalmente filtrado por categoría).
     */
    public function apiIndex(Request $request)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $seleccion = $request->query('categoria', 'TODOS');

        if ($seleccion !== 'TODOS' && ! $categorias->firstWhere('id', (int) $seleccion)) {
            $seleccion = 'TODOS';
        }

        $productos = Producto::with('categoria')
            ->when($seleccion !== 'TODOS', fn ($q) => $q->where('fk_categoria_id', $seleccion))
            ->orderBy('nombre')
            ->get()
            ->map(fn (Producto $p) => [
                'id' => $p->id,
                'nombre' => $p->nombre,
                'descripcion' => $p->descripcion,
                'precio' => (float) $p->precio,
                'descuento' => (int) $p->descuento,
                'iva' => (int) $p->iva,
                'ingredientes' => $p->ingredientes,
                'categoria' => $p->categoria?->nombre,
                'imagen' => $this->rutaImagen($p),
            ]);

        return response()->json([
            'categoria' => $seleccion,
            'total' => $productos->count(),
            'productos' => $productos,
        ]);
    }

    /**
     * Endpoint API: listado de categorías.
     */
    public function apiCategorias()
    {
        return response()->json([
            'categorias' => Categoria::orderBy('nombre')
                ->get(['id', 'nombre', 'descripcion'])
                ->map(fn ($c) => [
                    'id' => $c->id,
                    'nombre' => $c->nombre,
                    'descripcion' => $c->descripcion,
                    'total_productos' => $c->productos()->count(),
                ]),
        ]);
    }

    /**
     * Endpoint API: detalle de un producto.
     */
    public function apiShow(Producto $producto)
    {
        $producto->load('categoria');

        return response()->json([
            'producto' => [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'descripcion' => $producto->descripcion,
                'precio' => (float) $producto->precio,
                'descuento' => (int) $producto->descuento,
                'iva' => (int) $producto->iva,
                'ingredientes' => $producto->ingredientes,
                'categoria' => $producto->categoria?->nombre,
                'imagen' => $this->rutaImagen($producto),
            ],
        ]);
    }

    /**
     * Endpoint que sirve la imagen física de un producto desde el disco.
     */
    public function imagen(Producto $producto)
    {
        $ruta = $producto->ruta_imagen;

        abort_unless($ruta && is_file($ruta), 404, 'Imagen no encontrada');

        return response()->file($ruta);
    }
}
