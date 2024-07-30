<?php

namespace App\Http\Controllers;

use App\Models\Upvote;
use Illuminate\Http\Request;

class UpvoteController extends Controller
{
    public function listar()
    {
        $upvotes = Upvote::all();
        return view("listar",[ "upvotes" => $upvotes ]);
    }

    public function insertar(Request $request){
        $upvote = new Upvote();
        $upvote -> upvote = $request -> upvote("upvote");
        $upvote -> post_id = $request -> upvote("post_id");
        $upvote -> usuario_id = $request -> upvote("usuario_id");

        $upvote -> save();
        return redirect("/")->with("mensaje","Upvote insertado correctamente");
    }

    public function eliminar(Request $request,$id){
        $upvote = upvote::findOrFail($id);
        $upvote -> delete();
        return redirect("/")->with("mensaje","Upvote eliminado correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request,$id){
        $upvote = upvote::findOrFail($id);
        return view("editar",[ "upvote" => $upvote ]);
    }

    public function modificar(Request $request){
        $upvote = upvote::findOrFail($request -> upvote("id"));
        $upvote -> upvote = $request -> upvote("upvote");
        $upvote -> post_id = $request -> upvote("post_id");
        $upvote -> usuario_id = $request -> upvote("usuario_id");

        $upvote -> save();
        return redirect("/")->with("mensaje","Upvote modificado correctamente"); 
    }
}
