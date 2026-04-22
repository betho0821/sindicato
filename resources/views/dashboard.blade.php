@extends('layouts.app')

@section('content')

    <h1 class="mb-4">Dashboard</h1>

    <div class="row mb-4">

        <div class="col">
            <div class="card p-3 text-center bg-light">
                <h5>Total Agremiados</h5>
                <h2>{{ $totalAgremiados }}</h2>
            </div>
        </div>

        <div class="col">
            <div class="card p-3 text-center bg-light">
                <h5>Total Recaudado</h5>
                <h2>${{ number_format($totalCuotas, 2) }}</h2>
            </div>
        </div>

        <div class="col">
            <div class="card p-3 text-center bg-light">
                <h5>Sindical</h5>
                <h2>${{ number_format($totalSindical, 2) }}</h2>
            </div>
        </div>

        <div class="col">
            <div class="card p-3 text-center bg-light">
                <h5>Abogado</h5>
                <h2>${{ number_format($totalAbogado, 2) }}</h2>
            </div>
        </div>

    </div>

    <div class="card p-3 mb-4">
        <h4>Ingresos por mes</h4>
        <canvas id="graficaCuotas"></canvas>
    </div>

    <h4>Últimas cuotas registradas</h4>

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
            @forelse($ultimasCuotas as $c)
                <tr>
                    <td>{{ $c->agremiado->nombre }} {{ $c->agremiado->apellido_paterno }}</td>
                    <td>{{ strtoupper($c->tipo) }}</td>
                    <td>${{ number_format($c->cantidad, 2) }}</td>
                    <td>{{ $c->fecha_pago }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Sin registros</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- 🔥 SCRIPTS AL FINAL -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const meses = @json($cuotasPorMes->pluck('mes'));
            const sindical = @json($cuotasPorMes->pluck('sindical'));
            const abogado = @json($cuotasPorMes->pluck('abogado'));

            const nombresMeses = [
                '', 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun',
                'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'
            ];

            const mesesTexto = meses.map(m => nombresMeses[m]);

            const ctx = document.getElementById('graficaCuotas').getContext('2d');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: mesesTexto,
                    datasets: [
                        {
                            label: 'Sindical',
                            data: sindical
                        },
                        {
                            label: 'Abogado',
                            data: abogado
                        }
                    ]
                }
            });

        });
    </script>

@endsection