<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    public function guardar(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:catalogodeusuarios,correo_electronico',
            'password' => 'required'
        ]);

        $nuevoUsuario = new Usuario();
        $nuevoUsuario->nombre_completo = $request->nombre;
        $nuevoUsuario->correo_electronico = $request->email;
        $nuevoUsuario->contrasena_hash = bcrypt($request->password);

        $nuevoUsuario->save();
        return redirect('/')->with('mensaje', '¡Usuario registrado con éxito!');
    }

    public function listar()
    {
        $usuarios = Usuario::orderBy('nombre_completo', 'asc')->get();
        return view('usuarios.listar', compact('usuarios'));
    }

    public function eliminar($id)
    {
        $usuario = Usuario::find($id);
        if($usuario){
            $usuario->delete();
        }
        return redirect('/usuarios');
    }

    public function editar($id)
    {
        $usuario = Usuario::find($id);
        return view('usuarios.editar', compact('usuario'));
    }

    public function actualizar(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:catalogodeusuarios,correo_electronico,' . $id . ',id_usuario',
        ]);

        $usuario = Usuario::find($id);
        $usuario->nombre_completo = $request->nombre;
        $usuario->correo_electronico = $request->email;
        if ($request->filled('password')) {
            $usuario->contrasena_hash = bcrypt($request->password);
        }

        $usuario->save();

        return redirect('/usuarios')->with('mensaje', '¡Usuario actualizado con éxito!');
    }
}