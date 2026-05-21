<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Material;

class MaterialController extends Controller
{
    public function listar()
    {
        $materiales = Material::all();
        return view('materiales.listar', compact('materiales'));
    }

    public function agregar()
    {
        return view('materiales.agregar');
    }
    
    public function guardar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string'
        ]);

        Material::create([
            'nombre_material' => $request->nombre,
            'descripcion' => $request->descripcion
        ]);

        return redirect('/materiales')->with('mensaje', '¡Material guardado exitosamente!');
    }

    public function editar($id)
    {
        $material = Material::findOrFail($id);
        return view('materiales.editar', compact('material'));
    }

    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string'
        ]);

        $material = Material::findOrFail($id);
        $material->update([
            'nombre_material' => $request->nombre,
            'descripcion' => $request->descripcion
        ]);

        return redirect('/materiales')->with('mensaje', '¡Material actualizado correctamente!');
    }

    public function eliminar($id)
    {
        $material = Material::findOrFail($id);
        $material->delete();

        return redirect('/materiales')->with('mensaje', '¡Material eliminado del inventario!');
    }
}