@extends('layouts.navigation')

@section('title', 'Crear Movimiento')

@section('content')

<div class="container mt-4">

    <h2 class="fw-bold mb-4">Crear Movimiento</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Corrige los siguientes errores:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('movements.store') }}" method="POST">
        @csrf

        <div class="row">

            <!-- Tipo -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Tipo de Movimiento</label>
                <select name="type" class="form-control" required>
                    @foreach ($movements_types as $type)
                        <option value="{{ $type }}">{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Cantidad -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Cantidad</label>
                <input type="number" step="0.01" name="ammount" class="form-control"
                    value="{{ old('ammount') }}" required>
            </div>

            <!-- Punto de venta -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Punto de Venta</label>
                <input type="text" name="sale_point" class="form-control"
                    value="{{ old('sale_point') }}" required>
            </div>

            <!-- Producto -->
            <div class="col-md-6 mb-3">
                <label class="form-label">Producto</label>
                <select name="product" class="form-control" required>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Nota -->
            <div class="col-12 mb-3">
                <label class="form-label">Nota</label>
                <textarea name="note" class="form-control" rows="3">{{ old('note') }}</textarea>
            </div>

        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('movements.index') }}" class="btn btn-secondary">Cancelar</a>
            <button class="btn btn-primary">Guardar</button>
        </div>

    </form>

</div>

@endsection