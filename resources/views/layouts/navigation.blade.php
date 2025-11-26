<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'La Caja de Postres - Gestión')</title>

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --color-primary: #f9ffb8; /* limon */
            --color-secondary: #fff2d6; /* crema */
            --color-accent: #fffef5; /* light */
            --color-danger: #6b4f3a; /* cafe */
            --color-menta: #9bd3a0; /* menta */
            --color-choco: #8b5e3c; /* chocolate */
        }
        
        body { 
            background-color: var(--color-accent); 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar { 
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary)); 
            box-shadow: 0 2px 10px rgba(107, 79, 58, 0.1);
            border-bottom: 2px solid rgba(107, 79, 58, 0.1);
        }

        .navbar-brand, .nav-link { 
            color: #000 !important; 
            font-weight: 500; 
        }
        
        .nav-link:hover { 
            color: var(--color-danger) !important; 
            transform: translateY(-1px);
        }
        
        .nav-link.active {
            color: var(--color-danger) !important;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.3);
            border-radius: 5px;
        }

        footer { 
            background: var(--color-danger); 
            color: #fff; 
            padding: 10px 0; 
            text-align: center; 
            position: fixed; 
            bottom: 0; 
            width: 100%; 
            font-size: 14px; 
        }

        main { 
            padding-top: 80px; 
            padding-bottom: 60px; 
            min-height: calc(100vh - 140px);
        }

        /* Botones con estilo postre */
        .btn-postre {
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
            border: 1px solid rgba(107, 79, 58, 0.2);
            color: #000 !important;
            font-weight: 500;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .btn-postre:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(107, 79, 58, 0.15);
            color: var(--color-danger) !important;
        }

        /* Cards con estilo postre */
        .card-postre {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(107, 79, 58, 0.1);
            background: white;
        }
        
        .card-header-postre {
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
            color: #000;
            border-radius: 10px 10px 0 0 !important;
            font-weight: 600;
        }

        /* Badges con colores de postres */
        .badge-limon { background-color: var(--color-primary); color: #000; }
        .badge-crema { background-color: var(--color-secondary); color: #000; }
        .badge-cafe { background-color: var(--color-danger); color: #fff; }
        .badge-menta { background-color: var(--color-menta); color: #000; }

        /* Dropdown personalizado */
        .dropdown-menu {
            border: 1px solid rgba(107, 79, 58, 0.1);
            box-shadow: 0 4px 15px rgba(107, 79, 58, 0.1);
        }
        
        .dropdown-item:hover {
            background: linear-gradient(90deg, var(--color-primary), var(--color-secondary));
            color: #000;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fa-solid fa-cake-candles mr-2"></i> La Caja de Postres
            </a>
            
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                           href="{{ route('dashboard') }}">
                            <i class="fa-solid fa-gauge-high mr-1"></i> Dashboard
                        </a>
                    </li>

                    <!-- Productos -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" 
                           href="{{ route('products.index') }}">
                            <i class="fa-solid fa-box-open mr-1"></i> Productos
                        </a>
                    </li>

                    <!-- Movimientos -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('movements.*') ? 'active' : '' }}" 
                           href="{{ route('movements.index') }}">
                            <i class="fa-solid fa-arrows-rotate mr-1"></i> Movimientos
                        </a>
                    </li>

                    <!-- Reportes -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" 
                           href="{{ route('reports.index') }}">
                            <i class="fa-solid fa-chart-bar mr-1"></i> Reportes
                        </a>
                    </li>

                    <!-- Dropdown de Usuario -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" 
                           role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa-solid fa-user mr-1"></i> {{ Auth::user()->name ?? 'Usuario' }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fa-solid fa-user-pen mr-2"></i>Mi Perfil
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fa-solid fa-right-from-bracket mr-2"></i>Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
                
                <!-- Botones de acción adicionales -->
                <div class="ml-3 d-none d-lg-block">
                    <a href="{{ route('reports.exportPdf') }}" target="_blank" 
                       class="btn btn-postre btn-sm">
                        <i class="fa-solid fa-file-pdf mr-1"></i>Exportar PDF
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main class="container">
        <!-- Alertas -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-check-circle mr-2"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fa-solid fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        &copy; {{ date('Y') }} La Caja de Postres - Sistema de Gestión desarrollado con Laravel & Bootstrap
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <script>
        // Script para mejorar la interactividad
        $(document).ready(function() {
            // Cerrar navbar en móvil al hacer clic en un link
            $('.nav-link').on('click', function() {
                $('.navbar-collapse').collapse('hide');
            });
            
            // Tooltips
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
    
    @stack('scripts')
</body>
</html>