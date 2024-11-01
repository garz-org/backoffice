<?php

namespace App\Http\Controllers;

use App\Models\Publicacion;
use Illuminate\Http\Request;
use app\Models\Comentario;
use Exception;

class PublicacionController extends Controller
{
    public function listar()
    {
        $publicaciones = Publicacion::all();
        return view("publicaciones.listar", ["publicaciones" => $publicaciones]);
    }

    public function insertar(Request $request)
    {
        try {
            $publicacion = new Publicacion();
            $publicacion->persona_id = $request->post("persona_id");
            $publicacion->contenido = $request->post("contenido");
            $publicacion->url = $request->post("url");
            $publicacion->tipo = $request->post("tipo");

            $publicacion->save();
        } catch (Exception $e) {
            return redirect("publicaciones/listar")->with("mensaje", $e->getMessage());
        }
        return redirect("publicaciones/listar")->with("mensaje", "Post insertado correctamente");
    }

    public function eliminar(Request $request, $id)
    {
        $publicacion = Publicacion::findOrFail($id);
        $publicacion->comentarios()->delete();
        $publicacion->interactuan()->delete();
        $publicacion->delete();
        return redirect("publicaciones/listar")->with("mensaje", "Post eliminado correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request, $id)
    {
        $publicacion = Publicacion::findOrFail($id);
        return view("publicaciones.editar", ["publicacion" => $publicacion]);
    }

    public function modificar(Request $request)
    {
        try {
            $publicacion = Publicacion::findOrFail($request->post("id"));
            $publicacion->persona_id = $request->post("persona_id");
            $publicacion->contenido = $request->post("contenido");
            $publicacion->url = $request->post("url");
            $publicacion->tipo = $request->post("tipo");

            $publicacion->save();
        } catch (Exception $e) {
            return redirect("publicaciones/listar")->with("mensaje", $e->getMessage());
        }
        return redirect("publicaciones/listar")->with("mensaje", "Post modificado correctamente");
    }
}
