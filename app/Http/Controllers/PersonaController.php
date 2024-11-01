<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;
use Exception;

class PersonaController extends Controller
{
    public function listar()
    {
        $personas = Persona::all();
        return view("personas.listar", ["personas" => $personas]);
    }

    public function insertar(Request $request)
    {
        try {
            $persona = new Persona();
            $persona->user_id = $request->post("user_id");
            $persona->nombre = $request->post("nombre");
            $persona->apellido = $request->post("apellido");
            $persona->biografia = $request->post("biografia");
            $persona->foto = $request->post("foto");
            $persona->publico = $request->post("publico");

            $persona->save();
        } catch (Exception $e) {
            return redirect("personas/listar")->with("mensaje", $e->getMessage());
        }
        return redirect("personas/listar")->with("mensaje", "Persona insertada correctamente");
    }

    public function eliminar(Request $request, $id)
    {
        $persona = Persona::findOrFail($id);
        $persona->delete();
        return redirect("personas/listar")->with("mensaje", "Persona eliminada correctamente");
    }

    public function mostrarFormularioDeEdicion(Request $request, $id)
    {
        $persona = Persona::findOrFail($id);
        return view("personas.editar", ["persona" => $persona]);
    }

    public function modificar(Request $request)
    {
        try {
            $persona = Persona::findOrFail($request->post("id"));
            $persona->user_id = $request->post("user_id");
            $persona->nombre = $request->post("nombre");
            $persona->apellido = $request->post("apellido");
            $persona->biografia = $request->post("biografia");
            $persona->foto = $request->post("foto");
            $persona->publico = $request->post("publico");

            $persona->save();
        } catch (Exception $e) {
            return redirect("personas/listar")->with("mensaje", $e->getMessage());
        }
        return redirect("personas/listar")->with("mensaje", "Persona modificada correctamente");
    }
}
