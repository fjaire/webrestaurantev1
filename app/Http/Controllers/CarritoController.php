<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class CarritoController extends Controller
{
    /**
     * Devuelve el carrito almacenado en la sesión.
     * Estructura: [id_producto => ['id', 'nombre', 'precio', 'imagen', 'cantidad']]
     */
    private function items(): array
    {
        return session('carrito', []);
    }

    /**
     * Calcula el total de unidades del carrito (para el badge del menú).
     */
    public static function totalUnidades(): int
    {
        return array_sum(array_column(session('carrito', []), 'cantidad'));
    }

    /**
     * Vista del carrito.
     */
    public function index()
    {
        $items = $this->items();

        $subtotal = 0;
        foreach ($items as $item) {
            $precioConDescuento = $item['precio'] * (1 - $item['descuento'] / 100);
            $subtotal += $precioConDescuento * $item['cantidad'];
        }

        $iva = $subtotal * 0.15; // IVA general 15%
        $total = $subtotal + $iva;

        return view('carrito.index', compact('items', 'subtotal', 'iva', 'total'));
    }

    /**
     * Agrega un producto al carrito (o incrementa su cantidad).
     */
    public function agregar(Request $request, Producto $producto)
    {
        $cantidad = max(1, (int) $request->input('cantidad', 1));
        $carrito = $this->items();

        if (isset($carrito[$producto->id])) {
            $carrito[$producto->id]['cantidad'] += $cantidad;
        } else {
            $carrito[$producto->id] = [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'precio' => (float) $producto->precio,
                'descuento' => (int) $producto->descuento,
                'cantidad' => $cantidad,
                'imagen' => $producto->ruta_imagen && is_file($producto->ruta_imagen)
                    ? route('catalogo.imagen', $producto->id)
                    : null,
            ];
        }

        session(['carrito' => $carrito]);

        return back()->with('success', '"'.$producto->nombre.'" se agregó al carrito.');
    }

    /**
     * Actualiza la cantidad de un producto del carrito.
     */
    public function actualizar(Request $request, Producto $producto)
    {
        $cantidad = max(1, (int) $request->input('cantidad', 1));
        $carrito = $this->items();

        if (isset($carrito[$producto->id])) {
            $carrito[$producto->id]['cantidad'] = $cantidad;
            session(['carrito' => $carrito]);
        }

        return redirect()->route('carrito.index')->with('success', 'Cantidad actualizada.');
    }

    /**
     * Elimina un producto del carrito.
     */
    public function eliminar(Producto $producto)
    {
        $carrito = $this->items();
        unset($carrito[$producto->id]);
        session(['carrito' => $carrito]);

        return redirect()->route('carrito.index')->with('success', 'Producto eliminado del carrito.');
    }

    /**
     * Vacía el carrito completo.
     */
    public function vaciar()
    {
        session()->forget('carrito');

        return redirect()->route('carrito.index')->with('success', 'Carrito vaciado.');
    }
}
