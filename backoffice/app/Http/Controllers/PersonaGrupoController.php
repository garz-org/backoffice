<?php

namespace App\Http\Controllers;

use App\Models\PersonaGrupo;
use Illuminate\Http\Request;
use Exception;

class PersonaGrupoController extends Controller
{
    public function listar()
    {
        $personaGrupos = PersonaGrupo::all();
        return view("personaGrupos.listar", ["personaGrupos" => $personaGrupos]);
    }

    public function insertar(Request $request)
    {
        try {
            $personaGrupo = new PersonaGrupo();
            $personaGrupo->persona_id = $request->post("persona_id");
            $personaGrupo->grupo_id = $request->post("grupo_id");
            $personaGrupo->rol_id = $request->post("rol_id");

            $personaGrupo->save();
        } catch (Exception $e) {
            return redirect("personaGrupos/listar")->with("mensaje", $e->getMessage());
        }
        return redirect("personaGrupos/listar")->with("mensaje", "PersonaGrupo insertado correctamente");
    }

    public function eliminar(Request $request, $id)
    {
        $personaGrupo = PersonaGrupo::findOrFail($id);
        $personaGrupo->delete();

        return redirect("personaGrupos/listar")->with("mensaje", "PersonaGrupo eliminado correctamente");
    }


    public function mostrarFormularioDeEdicion(Request $request, $id)
    {
        $personaGrupo = PersonaGrupo::findOrFail($id);

        return view("personaGrupos.editar", ["personaGrupo" => $personaGrupo]);
    }

    public function modificar(Request $request)
    {
        try {
            $personaGrupo = PersonaGrupo::findOrFail($request->post("id"));

            $personaGrupo->persona_id = $request->post("persona_id");
            $personaGrupo->grupo_id = $request->post("grupo_id");
            $personaGrupo->rol_id = $request->post("rol_id");

            $personaGrupo->save();
        } catch (Exception $e) {
            return redirect("personaGrupos/listar")->with("mensaje", $e->getMessage());
        }
        return redirect("personaGrupos/listar")->with("mensaje", "personaGrupo modificado correctamente");
    }

}
