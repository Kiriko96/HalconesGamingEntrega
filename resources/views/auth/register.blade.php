<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro Temporal - Halcones Gaming</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="halcones-layout d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="container">
        <div class="mx-auto" style="max-width: 500px;">
            <div class="card p-4 shadow-lg border-0 rounded-4" style="background: rgba(255,255,255,0.9);">
                <h2 class="text-primary text-center fw-bold mb-4">Crear Cuenta Nueva</h2>
                
                <form action="{{ route('registro.guardar') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3 text-start">
                            <label class="badge bg-primary rounded-pill mb-2">Nombre</label>
                            <input type="text" name="name" class="form-control rounded-pill border-0 bg-light shadow-sm" required>
                        </div>
                        <div class="col-md-6 mb-3 text-start">
                            <label class="badge bg-primary rounded-pill mb-2">Apellido</label>
                            <input type="text" name="last_name" class="form-control rounded-pill border-0 bg-light shadow-sm" required>
                        </div>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="badge bg-primary rounded-pill mb-2">Nickname</label>
                        <input type="text" name="nickname" class="form-control rounded-pill border-0 bg-light shadow-sm" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3 text-start">
                            <label class="badge bg-primary rounded-pill mb-2">Matrícula</label>
                            <input type="text" name="matricula" class="form-control rounded-pill border-0 bg-light shadow-sm" required>
                        </div>
                        <div class="col-md-6 mb-3 text-start">
                            <label class="badge bg-primary rounded-pill mb-2">Edad</label>
                            <input type="number" name="age" class="form-control rounded-pill border-0 bg-light shadow-sm" required>
                        </div>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="badge bg-primary rounded-pill mb-2">Carrera</label>
                        <input type="text" name="carrera" class="form-control rounded-pill border-0 bg-light shadow-sm" required>
                    </div>

                    <div class="mb-3 text-start">
                        <label class="badge bg-primary rounded-pill mb-2">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control rounded-pill border-0 bg-light shadow-sm" required>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill w-100 fw-bold py-2 shadow mt-3">
                        REGISTRARSE E IR AL LOGIN
                    </button>
                    
                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}" class="text-decoration-none small">¿Ya tienes cuenta? Volver</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>