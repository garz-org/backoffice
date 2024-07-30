<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function listar()
    {
        $posts = Post::all();
        return view("listar",[ "posts" => $posts ]);
    }

    public function insertar(Request $request){
        $post = new Post();
        $post -> contenido = $request -> post("contenido");
        $post -> publico = $request -> post("publico");
        $post -> usuario_id = $request -> post("usuario_id");

        $post -> save();
        return redirect("/")->with("mensaje","Post insertado correctamente");
    }

    public function eliminar(Request $request,$id){
        $post = Post::findOrFail($id);
        $post -> delete();
        return redirect("/")->with("mensaje","Post eliminado correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request,$id){
        $post = Post::findOrFail($id);
        return view("editar",[ "post" => $post ]);
    }

    public function modificar(Request $request){
        $post = Post::findOrFail($request -> post("id"));
        $post -> contenido = $request -> post("contenido");
        $post -> publico = $request -> post("publico");
        $post -> usuario_id = $request -> post("usuario_id");

        $post -> save();
        return redirect("/")->with("mensaje","Post modificado correctamente"); 
    }
}
