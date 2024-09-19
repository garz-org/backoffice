<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publicacion extends Model
{
    use HasFactory;

    protected $table ='publicaciones';

    protected $fillable = [
        'persona_id',
        'contenido',
        'tipo',
        'url'
    ];

    public function comentarios(){
        return $this -> hasMany(Comentario::class);
    }

    public function interactuan(){
        return $this -> hasMany(Interactua::class);
    }
}
