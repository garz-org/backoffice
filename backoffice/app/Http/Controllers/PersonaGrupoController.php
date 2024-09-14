<?php

namespace App\Http\Controllers;

use App\Models\PersonaGrupo;
use Illuminate\Http\Request;

class PersonaGrupoController extends Controller
{
    public function listar()
    {
        $personaGrupos = PersonaGrupo::all();
        return view("personaGrupos.listar",[ "personaGrupos" => $personaGrupos ]);
    }

    public function insertar(Request $request){
        $personaGrupo = new PersonaGrupo();
        $personaGrupo -> persona_id = $request -> post("persona_id");
        $personaGrupo -> grupo_id = $request -> post("grupo_id");
        $personaGrupo -> rol_id = $request -> post("rol_id");

        $personaGrupo -> save();
        return redirect("personaGrupos/listar")->with("mensaje","PersonaGrupo insertado correctamente");
    }

    public function eliminar(Request $request, $persona_id, $grupo_id) {
        $personaGrupo = PersonaGrupo::where('persona_id', $persona_id)
                                    ->where('grupo_id', $grupo_id)
                                    ->firstOrFail();
        $personaGrupo->delete();
    
        return redirect("personaGrupos/listar")->with("mensaje", "PersonaGrupo eliminado correctamente");
    }
    

    public function mostrarFormularioDeEdicion(Request $request, $persona_id, $grupo_id) {
        $personaGrupo = PersonaGrupo::where('persona_id', $persona_id)
                                    ->where('grupo_id', $grupo_id)
                                    ->firstOrFail();
                                    
        return view("personaGrupos.editar", ["personaGrupo" => $personaGrupo]);
    }

    public function modificar(Request $request) {
        $persona_id = $request->post('persona_id');
        $grupo_id = $request->post('grupo_id');

        $personaGrupo = PersonaGrupo::where('persona_id', $persona_id)
                                    ->where('grupo_id', $grupo_id)
                                    ->firstOrFail();

        $personaGrupo->personaGrupo = $request->post('personaGrupo');
        $personaGrupo->save();       
        return redirect("personaGrupos/listar")->with("mensaje", "personaGrupo modificado correctamente");
    }
      
}
