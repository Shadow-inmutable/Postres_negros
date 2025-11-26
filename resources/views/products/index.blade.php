@extends('layouts.navigation')

@section('title', 'Productos')

@section('content')

<div class="container mt-4">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Productos</h2>
        <a href="{{ route('products.create') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> Nuevo Producto
        </a>
    </div>

    <!-- Tarjetas de Estadísticas -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="card shadow-sm border-primary text-center">
                <div class="card-body">
                    <i class="fas fa-boxes fa-2x text-primary mb-3"></i>
                    <h5 class="card-title fw-bold">Total Productos</h5>
                    <p class="card-text fs-4">{{ $products->count() }}</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card shadow-sm border-warning text-center">
                <div class="card-body">
                    <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
                    <h5 class="card-title fw-bold">Stock Bajo</h5>
                    <p class="card-text fs-4">
                        {{ $products->where('ammount', '<', 5)->count() }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card shadow-sm border-danger text-center">
                <div class="card-body">
                    <i class="fas fa-times-circle fa-2x text-danger mb-3"></i>
                    <h5 class="card-title fw-bold">Sin Stock</h5>
                    <p class="card-text fs-4">
                        {{ $products->where('ammount', '=', 0)->count() }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Productos -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Listado de Productos</h5>
        </div>

        <div class="card-body">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Talla</th>
                        <th>Unidad</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Notas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->size }}</td>
                            <td>{{ $product->unit }}</td>
                            <td>${{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->ammount }}</td>
                            <td>{{ $product->notes ?? '—' }}</td>

                            <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <!-- Ver -->
                                <a href="{{ route('products.show', $product->id) }}" 
                                class="btn btn-sm text-white shadow-sm"
                                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 8px;"
                                data-bs-toggle="tooltip" 
                                title="Ver detalles">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <!-- Editar -->
                                <a href="{{ route('products.edit', $product->id) }}" 
                                class="btn btn-sm text-white shadow-sm"
                                style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 8px;"
                                data-bs-toggle="tooltip"
                                title="Editar producto">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- PDF -->
                                <a href="{{ route('products.pdf', $product->id) }}" 
                                class="btn btn-sm text-white shadow-sm"
                                style="background: linear-gradient(135deg, #ff5858 0%, #f09819 100%); border-radius: 8px;"
                                data-bs-toggle="tooltip"
                                title="Generar PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>

                                <!-- Eliminar -->
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm text-white shadow-sm"
                                            style="background: linear-gradient(135deg, #434343 0%, #000000 100%); border-radius: 8px;"
                                            data-bs-toggle="tooltip"
                                            title="Eliminar producto"
                                            onclick="return confirm('¿Estás seguro de eliminar {{ $product->name }}?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No hay productos registrados</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection