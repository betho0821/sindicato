@extends('layouts.app')

@section('content')

    <!-- ALERTA -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <h1 class="mb-4">Agremiados</h1>

    <!-- BOTÓN -->
    <a href="/agremiados/create" class="btn btn-success mb-3">+ Nuevo Agremiado</a>

    <!-- BUSCADOR -->
    <div class="card p-3 mb-3">
        <form method="GET" action="/agremiados">
            <input type="text" name="buscar" class="form-control"
                placeholder="🔍 Buscar por nombre, CURP o número de control" value="{{ request('buscar') }}"
                onkeyup="clearTimeout(this.timer); this.timer=setTimeout(()=>this.form.submit(), 500);">
        </form>
    </div>

    <!-- MENSAJE DE BÚSQUEDA -->
    @if(request('buscar'))
        <div class="alert alert-info">
            Resultados para: <strong>{{ request('buscar') }}</strong>
        </div>
    @endif

    <!-- TABLA -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th># Control</th>
                <th>Nombre</th>
                <th>CURP</th>
                <th>Dependencia</th>
                <th>Expediente</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse($agremiados as $a)
                <tr>
                    <td>{{ $a->numero_control }}</td>
                    <td>{{ $a->nombre }} {{ $a->apellido_paterno }}</td>
                    <td>{{ $a->curp }}</td>
                    <td>{{ $a->dependencia->nombre ?? 'Sin dependencia' }}</td>
                    <td>{{ $a->numero_expediente }}</td>
                    <td>
                        <a href="/agremiados/{{ $a->id }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="/agremiados/{{ $a->id }}/edit" class="btn btn-warning btn-sm">Editar</a>

                        <form action="/agremiados/{{ $a->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este agremiado?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No hay registros</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- JS BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@endsection