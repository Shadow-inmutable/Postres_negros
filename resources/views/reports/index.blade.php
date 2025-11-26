@extends('layouts.navigation')
@section('title', 'Reportes con Gráficas')

@section('content')

<div class="container mt-4">
    <h2 class="fw-bold mb-4">📊 Reportes Gráficos</h2>

    <div class="card mb-4">
        <div class="card-header">Ventas / Salidas por Día</div>
        <div class="card-body">
            <canvas id="ventasDia"></canvas>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Ventas / Salidas por Mes</div>
        <div class="card-body">
            <canvas id="ventasMes"></canvas>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Ventas / Salidas por Año</div>
        <div class="card-body">
            <canvas id="ventasAnio"></canvas>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">Entradas vs Salidas</div>
        <div class="card-body">
            <canvas id="entradasVsSalidas"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    new Chart(document.getElementById('ventasDia'), {
        type: 'line',
        data: {
            labels: @json($ventasPorDia->pluck('fecha')->toArray()),
            datasets: [{
                label: 'Ventas por día',
                data: @json($ventasPorDia->pluck('total')->toArray()),
                borderWidth: 2,
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                fill: true
            }]
        }
    });

    new Chart(document.getElementById('ventasMes'), {
        type: 'bar',
        data: {
            labels: @json($ventasPorMes->pluck('mes')->toArray()),
            datasets: [{
                label: 'Ventas por mes',
                data: @json($ventasPorMes->pluck('total')->toArray()),
                borderWidth: 2,
                backgroundColor: 'rgba(54, 162, 235, 0.6)'
            }]
        }
    });

    new Chart(document.getElementById('ventasAnio'), {
        type: 'bar',
        data: {
            labels: @json($ventasPorAnio->pluck('anio')->toArray()),
            datasets: [{
                label: 'Ventas por año',
                data: @json($ventasPorAnio->pluck('total')->toArray()),
                borderWidth: 2,
                backgroundColor: 'rgba(255, 206, 86, 0.6)'
            }]
        }
    });

    new Chart(document.getElementById('entradasVsSalidas'), {
        type: 'pie',
        data: {
            labels: @json($entradasSalidas->pluck('type')->toArray()),
            datasets: [{
                label: 'Entradas vs Salidas',
                data: @json($entradasSalidas->pluck('total')->toArray()),
                backgroundColor: [
                    'rgba(255, 99, 132, 0.6)',
                    'rgba(75, 192, 192, 0.6)'
                ],
                borderWidth: 1
            }]
        }
    });
</script>

@endsection
