<?php

namespace App\Http\Controllers;

use App\Models\interactua;
use Illuminate\Http\Request;

class InteractuaController extends Controller
{
    public function listar()
    {
        $interactuan = Interactua::all();
        return view("interacciones.listar",[ "interactuan" => $interactuan ]);
    }

    public function insertar(Request $request){
        $interactua = new Interactua();
        $interactua -> interactua = $request -> post("interactua");
        $interactua -> persona_id = $request -> post("persona_id");
        $interactua -> publicacion_id = $request -> post("publicacion_id");

        $interactua -> save();
        return redirect("interacciones/listar")->with("mensaje","Interacción insertada correctamente");
    }

    public function eliminar(Request $request,$id){
        $interactua = Interactua::findOrFail($id);
        $interactua -> delete();
        return redirect("interacciones/listar")->with("mensaje","Interacción insertada correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request,$id){
        $interactua = Interactua::findOrFail($id);
        return view("interacciones.editar",[ "interactua" => $interactua ]);
    }

    public function modificar(Request $request){
        $interactua = interactua::findOrFail($request -> post("id"));
        $interactua -> interactua = $request -> post("interactua");
        $interactua -> persona_id = $request -> post("persona_id");
        $interactua -> publicacion_id = $request -> post("publicacion_id");

        $interactua -> save();
        return redirect("interacciones/listar")->with("mensaje","Interacción modificada correctamente"); 
    }
}
