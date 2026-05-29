@extends('layouts.app')

@section('content')

<div class='d-flex justify-content-between align-items-center mb-4'>

<h1>Proyectos</h1>

<span class='badge bg-secondary fs-6'>
{{ $proyectos->count() }} proyectos
</span>

</div>

<div class='row g-4'>

@foreach($proyectos as $proyecto)

<div class='col-md-4'>

<div class='card h-100 shadow-sm'>

<div class='card-body'>

<h5 class='card-title'>
{{ $proyecto->nombre }}
</h5>

<p class='card-text text-muted'>
{{ $proyecto->descripcion }}
</p>

<small class='text-secondary'>

Creado por:

<strong>

{{ $proyecto->usuario->nombre }}

</strong>

</small>

</div>

<div class='card-footer'>

<a
href='/proyectos/{{ $proyecto->id }}'
class='btn btn-primary btn-sm'>

Ver tareas

</a>

</div>

</div>

</div>

@endforeach

</div>

@endsection

