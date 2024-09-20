<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Http\Request;
use Exception;

class ComentarioController extends Controller
{
    public function listar()
    {
        $comentarios = Comentario::all();
        return view("comentarios.listar", ["comentarios" => $comentarios]);
    }

    public function insertar(Request $request)
    {
        try {
            $comentario = new Comentario();
            $comentario->publicacion_id = $request->post("publicacion_id");
            $comentario->persona_id = $request->post("persona_id");
            $comentario->contenido = $request->post("contenido");
            $comentario->comentario_id = $request->post("comentario_id");

            $comentario->save();
        } catch (Exception $e) {
            return redirect("comentarios/listar")->with("mensaje", $e->getMessage());
        }
        return redirect("comentarios/listar")->with("mensaje", "Comentario insertado correctamente");
    }

    public function eliminar(Request $request, $id)
    {
        $comentario = Comentario::findOrFail($id);
        $comentario->delete();
        return redirect("comentarios/listar")->with("mensaje", "Comentario eliminado correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request, $id)
    {
        $comentario = Comentario::findOrFail($id);
        return view("comentarios.editar", ["comentario" => $comentario]);
    }

    public function modificar(Request $request)
    {
        try {
        $comentario = Comentario::findOrFail($request->post("id"));
        $comentario->publicacion_id = $request->post("publicacion_id");
        $comentario->persona_id = $request->post("persona_id");
        $comentario->contenido = $request->post("contenido");
        $comentario->comentario_id = $request->post("comentario_id");

        $comentario->save();
        } catch (Exception $e) {
            return redirect("comentarios/listar")->with("mensaje", $e->getMessage());
        }
        return redirect("comentarios/listar")->with("mensaje", "Comentario modificado correctamente");
    }
}
