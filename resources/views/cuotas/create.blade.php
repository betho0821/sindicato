@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Registrar Cuota</h1>

    <form action="/cuotas" method="POST">
        @csrf

        <select name="tipo" class="form-control mb-2">
            <option value="">Seleccione tipo</option>
            <option value="sindical">Sindical</option>
            <option value="abogado">Abogado</option>
        </select>

        <input type="number" step="0.01" name="cantidad" class="form-control mb-2" placeholder="Cantidad">

        <input type="date" name="fecha_pago" class="form-control mb-2">

        <select name="agremiado_id" class="form-control mb-3">
            <option value="">Seleccione agremiado</option>
            @foreach($agremiados as $a)
                <option value="{{ $a->id }}">
                    {{ $a->nombre }} {{ $a->apellido_paterno }} ({{ $a->numero_control }})
                </option>
            @endforeach
        </select>

        <button class="btn btn-success">Guardar</button>
        <a href="/cuotas" class="btn btn-secondary">Volver</a>

    </form>

@endsection