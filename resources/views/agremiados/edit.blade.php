@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Editar Agremiado</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/agremiados/{{ $agremiado->id }}" method="POST">
        @csrf
        @method('PUT')

        <input name="numero_control" class="form-control mb-2" value="{{ $agremiado->numero_control }}"
            oninput="this.value=this.value.toUpperCase();">

        <input name="nombre" class="form-control mb-2" value="{{ $agremiado->nombre }}"
            oninput="this.value=this.value.toUpperCase();">

        <input name="apellido_paterno" class="form-control mb-2" value="{{ $agremiado->apellido_paterno }}"
            oninput="this.value=this.value.toUpperCase();">

        <input name="apellido_materno" class="form-control mb-2" value="{{ $agremiado->apellido_materno }}"
            oninput="this.value=this.value.toUpperCase();">

        <input type="date" name="fecha_nacimiento" class="form-control mb-2" value="{{ $agremiado->fecha_nacimiento }}">

        <input name="curp" class="form-control mb-2" value="{{ $agremiado->curp }}"
            oninput="this.value=this.value.toUpperCase();">

        <input name="rfc" class="form-control mb-2" value="{{ $agremiado->rfc }}"
            oninput="this.value=this.value.toUpperCase();">

        <input name="expediente_juridico" class="form-control mb-2" value="{{ $agremiado->expediente_juridico }}"
            oninput="this.value=this.value.toUpperCase();">

        <select name="dependencia_id" class="form-control mb-3">
            @foreach($dependencias as $dep)
                <option value="{{ $dep->id }}" {{ $agremiado->dependencia_id == $dep->id ? 'selected' : '' }}>
                    {{ $dep->nombre }}
                </option>
            @endforeach
        </select>

        <button class="btn btn-warning">Actualizar</button>
        <a href="/agremiados" class="btn btn-secondary">Volver</a>

    </form>

@endsection