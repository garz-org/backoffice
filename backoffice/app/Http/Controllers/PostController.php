<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use app\Models\Comentario;

class PostController extends Controller
{
    public function listar()
    {
        $posts = Post::all();
        return view("posts.listar",[ "posts" => $posts ]);
    }

    public function insertar(Request $request){
        $post = new Post();
        $post -> contenido = $request -> post("contenido");
        $post -> publico = $request -> post("publico");
        $post -> usuario_id = $request -> post("usuario_id");

        $post -> save();
        return redirect("posts/listar")->with("mensaje","Post insertado correctamente");
    }

    public function eliminar(Request $request,$id){
        $post = Post::findOrFail($id);
        $post -> comentarios() -> delete();
        $post -> upvotes() -> delete();
        $post -> delete();
        return redirect("posts/listar")->with("mensaje","Post eliminado correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request,$id){
        $post = Post::findOrFail($id);
        return view("posts.editar",[ "post" => $post ]);
    }

    public function modificar(Request $request){
        $post = Post::findOrFail($request -> post("id"));
        $post -> contenido = $request -> post("contenido");
        $post -> publico = $request -> post("publico");
        $post -> usuario_id = $request -> post("usuario_id");

        $post -> save();
        return redirect("posts/listar")->with("mensaje","Post modificado correctamente"); 
    }
}
