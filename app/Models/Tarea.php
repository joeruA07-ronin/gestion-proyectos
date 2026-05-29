<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tareas';

    public $timestamps = false;

    // Una tarea pertenece a un proyecto
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id');
    }

    // Una tarea tiene un responsable
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    // Una tarea tiene muchos comentarios
    public function comentarios()
    {
        return $this->hasMany(Comentario::class, 'tarea_id');
    }
}

