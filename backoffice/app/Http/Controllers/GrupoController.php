<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use Illuminate\Http\Request;
use Exception;

class GrupoController extends Controller
{
    public function listar()
    {
        $grupos = Grupo::all();
        return view("grupos.listar", ["grupos" => $grupos]);
    }

    public function insertar(Request $request)
    {
        try {
            $grupo = new Grupo();
            $grupo->nombre = $request->post("nombre");
            $grupo->biografia = $request->post("biografia");
            $grupo->foto = $request->post("foto");

            $grupo->save();
        } catch (Exception $e) {
            return redirect("grupos/listar")->with("mensaje", $e->getMessage());
        }
        return redirect("grupos/listar")->with("mensaje", "Grupo insertado correctamente");
    }

    public function eliminar(Request $request, $id)
    {
        $grupo = Grupo::findOrFail($id);
        $grupo->delete();
        return redirect("grupos/listar")->with("mensaje", "Grupo eliminado correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request, $id)
    {
        $grupo = Grupo::findOrFail($id);
        return view("grupos.editar", ["grupo" => $grupo]);
    }

    public function modificar(Request $request)
    {
        try {
            $grupo = grupo::findOrFail($request->post("id"));
            $grupo->nombre = $request->post("nombre");
            $grupo->biografia = $request->post("biografia");
            $grupo->foto = $request->post("foto");

            $grupo->save();
        } catch (Exception $e) {
            return redirect("grupos/listar")->with("mensaje", $e->getMessage());
        }
        return redirect("grupos/listar")->with("mensaje", "Grupo modificado correctamente");
    }
}
