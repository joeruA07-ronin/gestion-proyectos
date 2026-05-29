@extends('layouts.app')

@section('content')

<h1 class='mb-4'>Tareas</h1>

<table class='table table-hover table-bordered'>

<thead class='table-dark'>

<tr>

<th>ID</th>
<th>Titulo</th>
<th>Proyecto</th>
<th>Responsable</th>
<th>Estado</th>
<th>Acciones</th>

</tr>

</thead>

<tbody>

@foreach($tareas as $tarea)

<tr>

<td>

{{ $tarea->id }}

</td>

<td>

{{ $tarea->titulo }}

</td>

<td>

{{ $tarea->proyecto->nombre }}

</td>

<td>

{{ $tarea->usuario->nombre }}

</td>

<td>

@php

$colores = [

'completada' => 'success',
'en_progreso' => 'warning',
'pendiente' => 'secondary'

];

@endphp

<span class='badge bg-{{ $colores[$tarea->estado] ?? "secondary" }}'>

{{ $tarea->estado }}

</span>

</td>

<td>

<a
href='/tareas/{{ $tarea->id }}'
class='btn btn-sm btn-outline-info'>

Ver

</a>

</td>

</tr>

@endforeach

</tbody>

</table>

@endsection

