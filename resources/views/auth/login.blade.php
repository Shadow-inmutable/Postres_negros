<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - La Caja de Postres</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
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
            --suave: #FFF8E1;
        }
        
        body {
            background: linear-gradient(135deg, var(--limon) 0%, var(--menta) 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(141, 110, 99, 0.3);
            overflow: hidden;
            max-width: 440px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--cafe) 0%, var(--cafe-claro) 100%);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1%, transparent 1%);
            background-size: 20px 20px;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(180deg); }
        }
        
        .brand-section {
            position: relative;
            z-index: 2;
        }
        
        .brand-icon {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            display: inline-block;
            animation: bounce 2s ease-in-out infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .login-body {
            padding: 2.5rem 2rem;
        }
        
        .form-group-custom {
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .form-label-custom {
            color: var(--texto-oscuro);
            font-weight: 600;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }
        
        .input-group-custom {
            position: relative;
        }
        
        .form-control-custom {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 0.875rem 1rem 0.875rem 3rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--suave);
        }
        
        .form-control-custom:focus {
            border-color: var(--cafe);
            box-shadow: 0 0 0 0.3rem rgba(141, 110, 99, 0.15);
            background: white;
            transform: translateY(-2px);
        }
        
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--cafe);
            z-index: 5;
            font-size: 1.1rem;
        }
        
        .btn-login-custom {
            background: linear-gradient(135deg, var(--cafe) 0%, var(--cafe-claro) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-login-custom:hover::before {
            left: 100%;
        }
        
        .btn-login-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(141, 110, 99, 0.4);
        }
        
        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .form-check-custom {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-check-input-custom {
            width: 1.2em;
            height: 1.2em;
            border: 2px solid var(--cafe-claro);
            border-radius: 4px;
            cursor: pointer;
        }
        
        .form-check-input-custom:checked {
            background-color: var(--cafe);
            border-color: var(--cafe);
        }
        
        .form-check-label-custom {
            color: var(--texto-oscuro);
            font-weight: 500;
            cursor: pointer;
        }
        
        .forgot-link {
            color: var(--cafe);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }
        
        .forgot-link:hover {
            color: var(--cafe-claro);
            text-decoration: underline;
        }
        
        .register-link-section {
            text-align: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e9ecef;
        }
        
        .register-link {
            color: var(--cafe);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .register-link:hover {
            color: var(--cafe-claro);
            transform: translateX(5px);
        }
        
        .error-message-custom {
            color: #e74c3c;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(231, 76, 60, 0.1);
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            border-left: 4px solid #e74c3c;
        }
        
        .floating-decoration {
            position: absolute;
            font-size: 1.5rem;
            opacity: 0.1;
            color: var(--cafe);
            animation: floatDecoration 8s ease-in-out infinite;
        }
        
        @keyframes floatDecoration {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(10px, -10px) rotate(90deg); }
            50% { transform: translate(0, -20px) rotate(180deg); }
            75% { transform: translate(-10px, -10px) rotate(270deg); }
        }
        
        .decoration-1 { top: 10%; left: 10%; animation-delay: 0s; }
        .decoration-2 { top: 20%; right: 15%; animation-delay: 1s; }
        .decoration-3 { bottom: 15%; left: 20%; animation-delay: 2s; }
        .decoration-4 { bottom: 25%; right: 10%; animation-delay: 3s; }
        
        .footer-text {
            color: var(--texto-oscuro);
            font-size: 0.9rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>
    <!-- Decoraciones flotantes -->
    <div class="floating-decoration decoration-1">
        <i class="fas fa-cookie-bite"></i>
    </div>
    <div class="floating-decoration decoration-2">
        <i class="fas fa-ice-cream"></i>
    </div>
    <div class="floating-decoration decoration-3">
        <i class="fas fa-cupcake"></i>
    </div>
    <div class="floating-decoration decoration-4">
        <i class="fas fa-birthday-cake"></i>
    </div>
    
    <div class="login-wrapper">
        <div class="login-container">
            <!-- Header -->
            <div class="login-header">
                <div class="brand-section">
                    <div class="brand-icon">
                        <i class="fas fa-birthday-cake"></i>
                    </div>
                    <h1 class="h3 mb-2 fw-bold">La Caja de Postres</h1>
                    <p class="mb-0 opacity-90">Iniciar Sesión</p>
                </div>
            </div>
            
            <!-- Form -->
            <div class="login-body">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="form-group-custom">
                        <label for="email" class="form-label-custom">
                            <i class="fas fa-envelope"></i>Correo Electrónico
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-envelope input-icon"></i>
                            <input id="email" 
                                   type="email" 
                                   class="form-control form-control-custom @error('email') is-invalid @enderror" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus 
                                   autocomplete="email"
                                   placeholder="tu@correo.com">
                        </div>
                        @error('email')
                            <div class="error-message-custom">
                                <i class="fas fa-exclamation-circle"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group-custom">
                        <label for="password" class="form-label-custom">
                            <i class="fas fa-lock"></i>Contraseña
                        </label>
                        <div class="input-group-custom">
                            <i class="fas fa-lock input-icon"></i>
                            <input id="password" 
                                   type="password" 
                                   class="form-control form-control-custom @error('password') is-invalid @enderror" 
                                   name="password" 
                                   required 
                                   autocomplete="current-password"
                                   placeholder="Ingresa tu contraseña">
                        </div>
                        @error('password')
                            <div class="error-message-custom">
                                <i class="fas fa-exclamation-circle"></i>{{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Remember & Forgot Password -->
                    <div class="remember-forgot">
                        <div class="form-check-custom">
                            <input id="remember_me" 
                                   type="checkbox" 
                                   class="form-check-input-custom" 
                                   name="remember">
                            <label for="remember_me" class="form-check-label-custom">
                                Recordarme
                            </label>
                        </div>
                        
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">
                                ¿Olvidaste tu contraseña?
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group-custom">
                        <button type="submit" class="btn btn-login-custom">
                            <i class="fas fa-sign-in-alt me-2"></i>Iniciar Sesión
                        </button>
                    </div>

                    <!-- Register Link -->
                    <div class="register-link-section">
                        <p class="mb-0 text-muted">
                            ¿No tienes una cuenta?
                            <a href="{{ route('register') }}" class="register-link">
                                Regístrate aquí <i class="fas fa-arrow-right"></i>
                            </a>
                        </p>
                    </div>

                    <!-- Footer Info -->
                    <div class="text-center mt-4">
                        <p class="footer-text mb-0">
                            Gestión de Inventario y Ventas para Postres
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script para mejoras de UX -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Efectos de focus mejorados
            const inputs = document.querySelectorAll('.form-control-custom');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });

            // Validación básica del formulario
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const email = document.getElementById('email').value;
                const password = document.getElementById('password').value;
                
                if (!email || !password) {
                    e.preventDefault();
                    // Aquí podrías agregar notificaciones más específicas
                }
            });

            // Efecto de carga en el botón
            const submitBtn = document.querySelector('.btn-login-custom');
            form.addEventListener('submit', function() {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Iniciando Sesión...';
                submitBtn.disabled = true;
            });
        });
    </script>
</body>
</html>