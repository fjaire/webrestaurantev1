<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductosController extends Controller
{
    public function crear()
    {
        return view('productos.crear');
    }

    public function leer()
    {
        $productos = Producto::all();

        return view('productos.leer', compact('productos'));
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
            'fecha_creacion' => 'required|date',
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
            'fecha_creacion' => 'required|date',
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
        $producto->fecha_creacion = $request->fecha_creacion;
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
