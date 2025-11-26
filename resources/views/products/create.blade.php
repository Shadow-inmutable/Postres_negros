@extends('layouts.navigation')

@section('title', 'Crear Producto - La Caja de Postres')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card card-postre">

                {{-- Encabezado --}}
                <div class="card-header card-header-postre">
                    <h4 class="mb-0">
                        <i class="fa-solid fa-plus-circle mr-2"></i> Crear Nuevo Producto
                    </h4>
                </div>

                {{-- Cuerpo --}}
                <div class="card-body">
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf

                        {{-- FILA 1: Nombre + Tamaño --}}
                        <div class="row">

                            {{-- Nombre --}}
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Nombre del Producto *</label>
                                <input type="text"
                                       name="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}"
                                       placeholder="Ej: Torta de Chocolate"
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Tamaño --}}
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Tamaño *</label>
                                <select name="size"
                                        class="form-control @error('size') is-invalid @enderror"
                                        required>
                                    <option value="">Seleccionar tamaño...</option>
                                    <option value="pequeño" {{ old('size') == 'pequeño' ? 'selected' : '' }}>Pequeño</option>
                                    <option value="mediano" {{ old('size') == 'mediano' ? 'selected' : '' }}>Mediano</option>
                                    <option value="grande" {{ old('size') == 'grande' ? 'selected' : '' }}>Grande</option>
                                </select>
                                @error('size')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        {{-- FILA 2: Precio + Unidad --}}
                        <div class="row">

                            {{-- Precio --}}
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Precio *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number"
                                           step="0.01"
                                           name="price"
                                           class="form-control @error('price') is-invalid @enderror"
                                           value="{{ old('price') }}"
                                           placeholder="0.00"
                                           required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Unidad --}}
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Unidad de Medida *</label>
                                <select name="unit"
                                        class="form-control @error('unit') is-invalid @enderror"
                                        required>
                                    <option value="">Seleccionar unidad...</option>
                                    <option value="unidad"  {{ old('unit') == 'unidad' ? 'selected' : '' }}>Unidad</option>
                                    <option value="docena"  {{ old('unit') == 'docena' ? 'selected' : '' }}>Docena</option>
                                    <option value="kg"      {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilogramo</option>
                                    <option value="gr"      {{ old('unit') == 'gr' ? 'selected' : '' }}>Gramo</option>
                                    <option value="lt"      {{ old('unit') == 'lt' ? 'selected' : '' }}>Litro</option>
                                    <option value="ml"      {{ old('unit') == 'ml' ? 'selected' : '' }}>Mililitro</option>
                                    <option value="porcion" {{ old('unit') == 'porcion' ? 'selected' : '' }}>Porción</option>
                                </select>
                                @error('unit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        {{-- FILA 3: Cantidad --}}
                        <div class="row">

                            <div class="col-md-12 mb-3">
                                <label class="font-weight-bold">Cantidad / Stock *</label>
                                <input type="number"
                                       name="ammount"
                                       class="form-control @error('ammount') is-invalid @enderror"
                                       value="{{ old('ammount') }}"
                                       placeholder="0"
                                       min="0"
                                       required>
                                @error('ammount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        {{-- Notas --}}
                        <div class="mb-3">
                            <label class="font-weight-bold">Notas / Descripción</label>
                            <textarea name="notes"
                                      class="form-control @error('notes') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Descripción del producto, ingredientes, características...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- BOTONES --}}
                        <div class="mt-4">
                            <button type="submit" class="btn btn-postre mr-2">
                                <i class="fa-solid fa-save mr-2"></i> Guardar Producto
                            </button>

                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                                <i class="fa-solid fa-times mr-2"></i> Cancelar
                            </a>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .form-control:focus {
        border-color: var(--color-danger);
        box-shadow: 0 0 0 0.2rem rgba(107, 79, 58, 0.25);
    }

    .input-group-text {
        background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
        border: 1px solid #ced4da;
        color: #000;
        font-weight: 500;
    }
</style>
@endpush