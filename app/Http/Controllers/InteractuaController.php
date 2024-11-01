<?php

namespace App\Http\Controllers;

use App\Models\interactua;
use Illuminate\Http\Request;
use Exception;

class InteractuaController extends Controller
{
    public function listar()
    {
        $interactuan = Interactua::all();
        return view("interacciones.listar", ["interactuan" => $interactuan]);
    }

    public function insertar(Request $request)
    {
        try {
            $interactua = new Interactua();
            $interactua->persona_id = $request->post("persona_id");
            $interactua->publicacion_id = $request->post("publicacion_id");
            $interactua->like = $request->post("like");
            $interactua->save();
        } catch (Exception $e) {
            return redirect("interacciones/listar")->with("mensaje", $e->getMessage());
        }
        return redirect("interacciones/listar")->with("mensaje", "Interacción insertada correctamente");
    }

    public function eliminar(Request $request, $id)
    {
        $interactua = Interactua::findOrFail($id);
        $interactua->delete();
        return redirect("interacciones/listar")->with("mensaje", "Interacción eliminada correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request, $id)
    {
        $interactua = Interactua::findOrFail($id);
        return view("interacciones.editar", ["interactua" => $interactua]);
    }

    public function modificar(Request $request)
    {
        $interactua = Interactua::findOrFail($request->post("id"));
        try {
            $interactua->persona_id = $request->post("persona_id");
            $interactua->publicacion_id = $request->post("publicacion_id");
            $interactua->like = $request->post("like");
            $interactua->save();
        } catch (Exception $e) {
            return redirect("interacciones/listar")->with("mensaje", $e->getMessage());
        }

        return redirect("interacciones/listar")->with("mensaje", "Interacción modificada correctamente");
    }
}
