@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Detalle del Agremiado</h1>
    <div class="row mb-3">
        <div class="col">
            <div class="alert alert-success">
                Total general: ${{ number_format($total, 2) }}
            </div>
        </div>

        <div class="col">
            <div class="alert alert-info">
                Sindical: ${{ number_format($totalSindical, 2) }}
            </div>
        </div>

        <div class="col">
            <div class="alert alert-warning">
                Abogado: ${{ number_format($totalAbogado, 2) }}
            </div>
        </div>
    </div>
    <a href="/agremiados" class="btn btn-secondary mb-3">← Volver</a>

    <!-- DATOS DEL AGREMIADO -->
    <div class="card p-3 mb-4">
        <h4>{{ $agremiado->nombre }} {{ $agremiado->apellido_paterno }}</h4>
        <p><strong>No. Control:</strong> {{ $agremiado->numero_control }}</p>
        <p><strong>CURP:</strong> {{ $agremiado->curp }}</p>
        <p><strong>Dependencia:</strong> {{ $agremiado->dependencia->nombre }}</p>
        <p><strong>Expediente:</strong> {{ $agremiado->numero_expediente }}</p>
    </div>

    <!-- TOTAL -->
    <div class="alert alert-success">
        <strong>Total pagado:</strong> ${{ number_format($total, 2) }}
    </div>
    <div class="card p-3 mb-3">
        <form method="GET">

            <div class="row">
                <div class="col">
                    <select name="tipo" class="form-control">
                        <option value="">-- Tipo --</option>
                        <option value="sindical" {{ request('tipo') == 'sindical' ? 'selected' : '' }}>Sindical</option>
                        <option value="abogado" {{ request('tipo') == 'abogado' ? 'selected' : '' }}>Abogado</option>
                    </select>
                </div>

                <div class="col">
                    <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
                </div>

                <div class="col">
                    <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
                </div>

                <div class="col">
                    <button class="btn btn-primary">Filtrar</button>
                    <a href="" class="btn btn-secondary">Limpiar</a>
                </div>
            </div>

        </form>
    </div>
    <!-- HISTORIAL -->
    <h4>Historial de Cuotas</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Fecha</th>
            </tr>
        </thead>

        <tbody>
            @forelse($agremiado->cuotas as $c)
                <tr>
                    <td>{{ strtoupper($c->tipo) }}</td>
                    <td>${{ number_format($c->cantidad, 2) }}</td>
                    <td>{{ $c->fecha_pago }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">No hay cuotas registradas</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection