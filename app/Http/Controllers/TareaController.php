<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\Request;

class TareaController extends Controller
{
    public function index()
    {
        $tareas = Tarea::with(['proyecto', 'usuario'])->get();

        return view('tareas.index', compact('tareas'));
    }

    public function show($id)
    {
        $tarea = Tarea::with([
            'proyecto',
            'usuario',
            'comentarios.usuario'
        ])->findOrFail($id);

        return view('tareas.show', compact('tarea'));
    }
}

