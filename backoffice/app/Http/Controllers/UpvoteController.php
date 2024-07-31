<?php

namespace App\Http\Controllers;

use App\Models\Upvote;
use Illuminate\Http\Request;

class UpvoteController extends Controller
{
    public function listar()
    {
        $upvotes = Upvote::all();
        return view("upvotes.listar",[ "upvotes" => $upvotes ]);
    }

    public function insertar(Request $request){
        $upvote = new Upvote();
        $upvote -> upvote = $request -> post("upvote");
        $upvote -> post_id = $request -> post("post_id");
        $upvote -> usuario_id = $request -> post("usuario_id");

        $upvote -> save();
        return redirect("upvotes/listar")->with("mensaje","Upvote insertado correctamente");
    }

    public function eliminar(Request $request,$id){
        $upvote = Upvote::findOrFail($id);
        $upvote -> delete();
        return redirect("upvotes/listar")->with("mensaje","Upvote eliminado correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request,$id){
        $upvote = upvote::findOrFail($id);
        return view("upvotes.editar",[ "upvote" => $upvote ]);
    }

    public function modificar(Request $request){
        $upvote = Upvote::findOrFail($request -> post("id"));
        $upvote -> upvote = $request -> post("upvote");
        $upvote -> post_id = $request -> post("post_id");
        $upvote -> usuario_id = $request -> post("usuario_id");

        $upvote -> save();
        return redirect("upvotes/listar")->with("mensaje","Upvote modificado correctamente"); 
    }
}
