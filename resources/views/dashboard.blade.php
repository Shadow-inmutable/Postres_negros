<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - La Caja de Postres</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --cafe: #8D6E63;
            --cafe-claro: #A1887F;
            --limon: #FFF9C4;
            --menta: #C8E6C9;
            --rosa: #F8BBD0;
            --milo: #FFECB3;
            --texto-oscuro: #5D4037;
        }
        
        .dashboard-header {
            background: linear-gradient(135deg, var(--cafe) 0%, var(--cafe-claro) 100%);
            color: white;
            padding: 2.5rem 0;
            margin-bottom: 2rem;
        }
        
        .welcome-card {
            background: linear-gradient(135deg, var(--cafe) 0%, var(--cafe-claro) 100%);
            color: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(141, 110, 99, 0.3);
        }
        
        .stats-card {
            background: white;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            height: 100%;
            border-left: 4px solid var(--cafe);
        }
        
        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }
        
        .stats-card .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        
        .quick-action-btn {
            background: white;
            border: 2px solid var(--limon);
            border-radius: 12px;
            padding: 1.25rem;
            text-align: center;
            transition: all 0.3s ease;
            color: var(--texto-oscuro);
            text-decoration: none;
            display: block;
            height: 100%;
        }
        
        .quick-action-btn:hover {
            background: var(--limon);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(141, 110, 99, 0.15);
        }
        
        .quick-action-btn i {
            font-size: 1.75rem;
            margin-bottom: 0.75rem;
            color: var(--cafe);
        }
        
        .recent-activity {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            height: 100%;
        }
        
        .activity-item {
            border-left: 3px solid var(--cafe);
            padding-left: 1rem;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .activity-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }
        
        .badge-custom {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body class="gradient-bg">
    <x-app-layout>
        <x-slot name="header">
            <div class="dashboard-header">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h1 class="h2 fw-bold mb-2">
                                <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                            </h1>
                            <p class="mb-0 opacity-90">Panel de control - La Caja de Postres</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="badge-custom rounded-pill px-3 py-2 d-inline-block">
                                <small>
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ now()->isoFormat('DD MMM YYYY') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </x-slot>

        <div class="container py-4">
            <!-- Tarjeta de Bienvenida -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="welcome-card">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h3 class="fw-bold mb-3">¡Bienvenido, {{ Auth::user()->name }}! 🎉</h3>
                                    <p class="mb-0 opacity-90">
                                        Gestiona tu inventario de postres de manera eficiente. 
                                        Todo está bajo control en La Caja de Postres.
                                    </p>
                                </div>
                                <div class="col-md-4 text-center">
                                    <i class="fas fa-birthday-cake fa-5x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas Rápidas -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="stats-card">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-muted mb-1">Total Productos</h6>
                                    <h4 class="mb-0" style="color: var(--cafe);">{{ $totalProducts ?? 0 }}</h4>
                                    <small class="text-muted">En inventario</small>
                                </div>
                                <div class="card-icon" style="background: var(--limon);">
                                    <i class="fas fa-boxes" style="color: var(--cafe);"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="stats-card">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-muted mb-1">Stock Bajo</h6>
                                    <h4 class="mb-0 text-warning">{{ $lowStockProducts ?? 0 }}</h4>
                                    <small class="text-muted">Necesitan atención</small>
                                </div>
                                <div class="card-icon" style="background: var(--milo);">
                                    <i class="fas fa-exclamation-triangle" style="color: var(--cafe);"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="stats-card">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-muted mb-1">Sin Stock</h6>
                                    <h4 class="mb-0 text-danger">{{ $outOfStockProducts ?? 0 }}</h4>
                                    <small class="text-muted">Productos agotados</small>
                                </div>
                                <div class="card-icon" style="background: var(--rosa);">
                                    <i class="fas fa-times-circle" style="color: var(--cafe);"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="stats-card">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="card-title text-muted mb-1">Valor Total</h6>
                                    <h4 class="mb-0 text-success">{{ $totalValue ?? '$0.00' }}</h4>
                                    <small class="text-muted">Inventario actual</small>
                                </div>
                                <div class="card-icon" style="background: var(--menta);">
                                    <i class="fas fa-dollar-sign" style="color: var(--cafe);"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acciones Rápidas y Actividad -->
            <div class="row">
                <!-- Acciones Rápidas -->
                <div class="col-lg-8 mb-4">
                    <div class="recent-activity p-4">
                        <h5 class="mb-3" style="color: var(--cafe);">
                            <i class="fas fa-bolt me-2"></i>Acciones Rápidas
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <a href="{{ route('products.index') }}" class="quick-action-btn">
                                    <i class="fas fa-box-open"></i>
                                    <h6 class="fw-bold">Gestionar Productos</h6>
                                    <small class="text-muted">Ver y administrar inventario</small>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('products.create') }}" class="quick-action-btn">
                                    <i class="fas fa-plus"></i>
                                    <h6 class="fw-bold">Nuevo Producto</h6>
                                    <small class="text-muted">Agregar al inventario</small>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('movements.index') }}" class="quick-action-btn">
                                    <i class="fas fa-exchange-alt"></i>
                                    <h6 class="fw-bold">Movimientos</h6>
                                    <small class="text-muted">Entradas y salidas</small>
                                </a>
                            </div>
                            <div class="col-md-6">
                                <a href="{{ route('reports.index') }}" class="quick-action-btn">
                                    <i class="fas fa-chart-bar"></i>
                                    <h6 class="fw-bold">Reportes</h6>
                                    <small class="text-muted">Estadísticas y análisis</small>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actividad Reciente -->
                <div class="col-lg-4 mb-4">
                    <div class="recent-activity p-4">
                        <h5 class="mb-3" style="color: var(--cafe);">
                            <i class="fas fa-history me-2"></i>Actividad Reciente
                        </h5>
                        <div class="activity-item">
                            <h6 class="fw-bold mb-1">Sistema Iniciado</h6>
                            <small class="text-muted">Sesión activa - {{ now()->format('H:i') }}</small>
                        </div>
                        <div class="activity-item">
                            <h6 class="fw-bold mb-1">Dashboard Cargado</h6>
                            <small class="text-muted">Vista principal del sistema</small>
                        </div>
                        <div class="activity-item">
                            <h6 class="fw-bold mb-1">Estadísticas Actualizadas</h6>
                            <small class="text-muted">Datos en tiempo real</small>
                        </div>
                        <div class="activity-item">
                            <h6 class="fw-bold mb-1">Listo para Operar</h6>
                            <small class="text-muted">Sistema completamente funcional</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-app-layout>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>