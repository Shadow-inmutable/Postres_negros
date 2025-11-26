@extends('layouts.navigation')

@section('title', 'Editar Producto')

@section('content')

<div class="container mt-4">

    <h2 class="fw-bold mb-4">Editar Producto</h2>

    {{-- Mostrar errores de validación --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Hubo algunos problemas:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulario --}}
    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">

            {{-- Nombre --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Nombre</label>
                <input type="text" name="name" class="form-control"
                    value="{{ old('name', $product->name) }}" required>
            </div>

            {{-- Tamaño --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Tamaño</label>
                <input type="text" name="size" class="form-control"
                    value="{{ old('size', $product->size) }}" required>
            </div>

            {{-- Precio --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Precio</label>
                <input type="number" step="0.01" name="price" class="form-control"
                    value="{{ old('price', $product->price) }}" required>
            </div>

            {{-- Unidad --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Unidad</label>
                <input type="text" name="unit" class="form-control"
                    value="{{ old('unit', $product->unit) }}" required>
            </div>

            {{-- Cantidad --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">Cantidad</label>
                <input type="number" step="0.01" name="ammount" class="form-control"
                    value="{{ old('ammount', $product->ammount) }}" required>
            </div>

            {{-- Notas --}}
            <div class="col-12 mb-3">
                <label class="form-label">Notas</label>
                <textarea name="notes" class="form-control" rows="3">{{ old('notes', $product->notes) }}</textarea>
            </div>

        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-primary">Actualizar</button>
        </div>

    </form>

</div>

@endsection