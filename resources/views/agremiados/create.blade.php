@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Nuevo Agremiado</h1>

    <!-- ERRORES -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/agremiados" method="POST">
        @csrf

        <input name="numero_control" class="form-control mb-2" placeholder="Número de control"
            value="{{ old('numero_control') }}" oninput="this.value=this.value.toUpperCase();">

        <input name="nombre" class="form-control mb-2" placeholder="Nombre" value="{{ old('nombre') }}"
            oninput="this.value=this.value.toUpperCase();">

        <input name="apellido_paterno" class="form-control mb-2" placeholder="Apellido paterno"
            value="{{ old('apellido_paterno') }}" oninput="this.value=this.value.toUpperCase();">

        <input name="apellido_materno" class="form-control mb-2" placeholder="Apellido materno"
            value="{{ old('apellido_materno') }}" oninput="this.value=this.value.toUpperCase();">

        <input type="date" name="fecha_nacimiento" class="form-control mb-2" value="{{ old('fecha_nacimiento') }}">

        <input name="curp" class="form-control mb-2" placeholder="CURP" value="{{ old('curp') }}"
            oninput="this.value=this.value.toUpperCase();">

        <input name="rfc" class="form-control mb-2" placeholder="RFC" value="{{ old('rfc') }}"
            oninput="this.value=this.value.toUpperCase();">

        <input name="expediente_juridico" class="form-control mb-2" placeholder="Ej: 20208/2029"
            value="{{ old('expediente_juridico') }}" oninput="this.value=this.value.toUpperCase();">

        <select name="dependencia_id" class="form-control mb-3">
            <option value="">Seleccione dependencia</option>
            @foreach($dependencias as $dep)
                <option value="{{ $dep->id }}" {{ old('dependencia_id') == $dep->id ? 'selected' : '' }}>
                    {{ $dep->nombre }}
                </option>
            @endforeach
        </select>

        <button class="btn btn-success">Guardar</button>
        <a href="/agremiados" class="btn btn-secondary">Volver</a>

    </form>

@endsection