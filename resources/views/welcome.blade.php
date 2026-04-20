<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Halcones Gaming</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="halcones-layout d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="container">
        <div class="text-center mb-5">
            <h1 class="main-title-gamer" style="font-size: 4rem; letter-spacing: 5px;">HALCONES GAMING</h1>
        </div>

        <div class="login-gamer-container mx-auto">
            <div class="row g-0">
                <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center bg-black bg-opacity-25 border-end border-secondary border-opacity-25 p-5">
                    <div class="halcon-bienvenida">
                        <img src="{{ asset('assets/img/Halcon1.png') }}" alt="Mascota Halcón" class="img-fluid">
                    </div>
                </div>

                <div class="col-lg-6 col-12 p-5">
                    <div class="text-center mb-5">
                        <span class="badge bg-transparent border border-info text-info px-4 py-2 rounded-pill shadow-sm" style="letter-spacing: 3px;">
                            ¡Bienvenidos a la Comunidad Halcones Gaming!
                        </span>
                    </div>

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="label-hud text-start">ID / Correo Electrónico</label>
                            <input type="email" name="email" class="form-control input-gamer" placeholder="admin@halcones.com" required>
                        </div>

                        <div class="mb-5">
                            <label class="label-hud text-start">Contraseña de Seguridad</label>
                            <input type="password" name="password" class="form-control input-gamer" required>
                        </div>

                        <button type="submit" class="btn btn-gamer w-100 py-3 rounded-pill shadow-lg fs-5">
                            INICIAR SESIÓN
                        </button>
                    </form> 

                    @if ($errors->any())
                        <div class="alert alert-danger bg-dark text-danger border-danger mt-4 text-center small">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    
                    <div class="d-flex justify-content-center gap-4 mt-5">
                        <img src="{{ asset('assets/img/DS.png') }}" class="social-icon" alt="Discord">
                        <img src="{{ asset('assets/img/FB.png') }}" class="social-icon" alt="Facebook">
                        <img src="{{ asset('assets/img/IG.png') }}" class="social-icon" alt="Instagram">
                        <img src="{{ asset('assets/img/TW.png') }}" class="social-icon" alt="Twitter">
                        <img src="{{ asset('assets/img/TK.png') }}" class="social-icon" alt="TikTok">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>