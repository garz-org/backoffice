<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use Illuminate\Http\Request;

class RolController extends Controller
{
    public function listar()
    {
        $roles = Rol::all();
        return view("roles.listar",[ "roles" => $roles ]);
    }

    public function insertar(Request $request){
        $rol = new rol();
        $rol -> rol = $request -> post("rol");

        $rol -> save();
        return redirect("roles/listar")->with("mensaje","Rol insertado correctamente");
    }

    public function eliminar(Request $request,$id){
        $rol = rol::findOrFail($id);
        $rol -> delete();
        return redirect("roles/listar")->with("mensaje","Rol eliminado correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request,$id){
        $rol = Rol::findOrFail($id);
        return view("roles.editar",[ "rol" => $rol ]);
    }

    public function modificar(Request $request){
        $rol = Rol::findOrFail($request -> post("id"));
        $rol -> rol = $request -> post("rol");

        $rol -> save();
        return redirect("roles/listar")->with("mensaje","Rol modificado correctamente"); 
    }
}
