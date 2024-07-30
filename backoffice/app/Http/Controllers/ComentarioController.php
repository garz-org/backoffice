<?php

namespace App\Http\Controllers;

use App\Models\Comentario;
use Illuminate\Http\Request;

class ComentarioController extends Controller
{
    public function listar()
    {
        $comentarios = Comentario::all();
        return view("listar",[ "comentarios" => $comentarios ]);
    }

    public function insertar(Request $request){
        $comentario = new Comentario();
        $comentario -> contenido = $request -> comentario("contenido");
        $comentario -> post_id = $request -> comentario("post_id");
        $comentario -> usuario_id = $request -> comentario("usuario_id");

        $comentario -> save();
        return redirect("/")->with("mensaje","Comentario insertado correctamente");
    }

    public function eliminar(Request $request,$id){
        $comentario = Comentario::findOrFail($id);
        $comentario -> delete();
        return redirect("/")->with("mensaje","Comentario eliminado correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request,$id){
        $comentario = Comentario::findOrFail($id);
        return view("editar",[ "comentario" => $comentario ]);
    }

    public function modificar(Request $request){
        $comentario = Comentario::findOrFail($request -> comentario("id"));
        $comentario -> contenido = $request -> comentario("contenido");
        $comentario -> post_id = $request -> comentario("post_id");
        $comentario -> usuario_id = $request -> comentario("usuario_id");

        $comentario -> save();
        return redirect("/")->with("mensaje","Comentario modificado correctamente"); 
    }
}
