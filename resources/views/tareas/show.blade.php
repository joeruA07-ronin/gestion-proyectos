@extends('layouts.app')

@section('content')

<a href='/tareas'
class='btn btn-outline-secondary btn-sm mb-3'>

&larr; Todas las tareas

</a>

<!-- Info de la tarea -->

<div class='card mb-4'>

<div class='card-header bg-dark text-white'>

<h4 class='mb-0'>

{{ $tarea->titulo }}

</h4>

</div>

<div class='card-body'>

<div class='row'>

<div class='col-md-4'>

<strong>Proyecto:</strong>

<a href='/proyectos/{{ $tarea->proyecto_id }}'>

{{ $tarea->proyecto->nombre }}

</a>

</div>

<div class='col-md-4'>

<strong>Responsable:</strong>

{{ $tarea->usuario->nombre }}

</div>

<div class='col-md-4'>

<strong>Estado:</strong>

<span class='badge bg-primary'>

{{ $tarea->estado }}

</span>

</div>

</div>

</div>

</div>

<!-- Comentarios -->

<h5>

Comentarios ({{ $tarea->comentarios->count() }})

</h5>

@forelse($tarea->comentarios as $comentario)

<div class='card mb-2'>

<div class='card-body py-2'>

<p class='mb-1'>

{{ $comentario->contenido }}

</p>

<small class='text-muted'>

— {{ $comentario->usuario->nombre }}

</small>

</div>

</div>

@empty

<p class='text-muted'>

Sin comentarios aun.

</p>

@endforelse

@endsection

