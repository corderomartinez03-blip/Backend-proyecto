<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;

class ProductoController extends Controller
{
    public function agregar()
    {
        return view('productos.agregar');
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'nombre_producto' => 'required',
            'precio_unitario' => 'required|numeric',
            'stock' => 'required|integer',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $producto = new Producto();
        $producto->nombre_producto = $request->nombre_producto;
        $producto->descripcion = $request->descripcion;
        $producto->precio_unitario = $request->precio_unitario;
        $producto->stock = $request->stock;
        $producto->dimensiones = $request->dimensiones;
        $producto->categoria = $request->categoria;

        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombreImagen = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/productos'), $nombreImagen);
            $producto->url_imagen = 'uploads/productos/' . $nombreImagen;
        } else {
            $producto->url_imagen = null;
        }

        $producto->save();
        return redirect('/productos')->with('mensaje', '¡Producto agregado con éxito!');
    }

    public function listar(Request $request)
    {
        $query = Producto::query();

        if ($request->filled('buscar')) {
            $query->where('nombre_producto', 'LIKE', '%' . $request->buscar . '%');
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        $productos = $query->get();
        $categorias = Producto::whereNotNull('categoria')
                               ->where('categoria', '!=', '')
                               ->distinct()
                               ->pluck('categoria')
                               ->sort()
                               ->values();

        $busqueda_actual = $request->buscar;
        $categoria_actual = $request->categoria;
        $carrito = session()->get('carrito', []);

        return view('productos.listar', compact('productos', 'categorias', 'busqueda_actual', 'categoria_actual', 'carrito'));
    }

    public function editar($id)
    {
        $producto = Producto::findOrFail($id);
        return view('productos.editar', compact('producto'));
    }

    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'nombre_producto' => 'required',
            'precio_unitario' => 'required|numeric',
            'stock' => 'required|integer',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $producto = Producto::findOrFail($id);
        $producto->nombre_producto = $request->nombre_producto;
        $producto->descripcion = $request->descripcion;
        $producto->precio_unitario = $request->precio_unitario;
        $producto->stock = $request->stock;
        $producto->dimensiones = $request->dimensiones;
        $producto->categoria = $request->categoria;

        if ($request->hasFile('imagen')) {
            $file = $request->file('imagen');
            $nombreImagen = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/productos'), $nombreImagen);
            $producto->url_imagen = 'uploads/productos/' . $nombreImagen;
        }

        $producto->save();
        return redirect('/productos')->with('mensaje', '¡Producto actualizado con éxito!');
    }

    public function eliminar($id)
    {
        $producto = Producto::findOrFail($id);

        if ($producto->url_imagen && file_exists(public_path($producto->url_imagen))) {
            unlink(public_path($producto->url_imagen));
        }

        $producto->delete();
        return redirect('/productos')->with('mensaje', '¡Producto eliminado con éxito!');
    }
}