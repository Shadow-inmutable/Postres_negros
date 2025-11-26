@extends('layouts.navigation')

@section('title', 'Movimientos')

@section('content')

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Movimientos</h2>
        <a href="{{ route('movements.create') }}" class="btn btn-primary">Agregar Movimiento</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">

            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Punto de Venta</th>
                        <th>Producto</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($movements as $movement)
                        <tr>
                            <td>{{ $movement->id }}</td>
                            <td>{{ ucfirst($movement->type) }}</td>
                            <td>{{ $movement->ammount }}</td>
                            <td>{{ $movement->sale_point }}</td>
                            <td>{{ $movement->product->name }}</td>

                            <td class="d-flex gap-2">

                                <!-- EDITAR -->
                                <a href="{{ route('movements.edit', $movement->id) }}"
                                    class="btn btn-warning btn-sm">Editar</a>

                                <!-- PDF -->
                                <a href="{{ route('movements.pdf', $movement->id) }}"
                                    class="btn btn-secondary btn-sm">PDF</a>

                                <!-- ELIMINAR -->
                                <form action="{{ route('movements.destroy', $movement->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('¿Eliminar este movimiento?')">
                                        Eliminar
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>

</div>

@endsection