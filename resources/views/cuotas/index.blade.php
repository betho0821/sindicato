@extends('layouts.app')

@section('content')

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<h1 class="mb-4">Historial de Cuotas</h1>

<a href="/cuotas/create" class="btn btn-success mb-3">+ Registrar Cuota</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Agremiado</th>
            <th>Tipo</th>
            <th>Cantidad</th>
            <th>Fecha</th>
        </tr>
    </thead>

    <tbody>
        @forelse($cuotas as $c)
            <tr>
                <td>{{ $c->agremiado->nombre }} {{ $c->agremiado->apellido_paterno }}</td>
                <td>{{ strtoupper($c->tipo) }}</td>
                <td>${{ $c->cantidad }}</td>
                <td>{{ $c->fecha_pago }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center">Sin registros</td>
            </tr>
        @endforelse
    </tbody>
</table>

@endsection