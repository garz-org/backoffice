<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Interactua extends Model
{
    use HasFactory, softDeletes;
    protected $table = 'interactuan';

    protected $fillable = [
        'persona_id',
        'publicacion_id',
        'like'
    ];

    public function publicacion(){
        return $this -> belongsTo(Publicacion::class);
    }
}
