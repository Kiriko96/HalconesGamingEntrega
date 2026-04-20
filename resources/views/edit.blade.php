<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Halcón - Halcones Gaming</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="halcones-layout">

    <div class="admin-wrapper">
        <aside class="admin-sidebar text-center">
            <img src="{{ asset('assets/img/LogoHG.png') }}" class="img-fluid mb-4 shadow-lg" style="max-width: 150px; filter: drop-shadow(0 0 10px #4895ef);">
            <h2 class="main-title-gamer" style="font-size: 1.5rem;">EDICIÓN</h2>
            <div class="mt-auto w-100 px-3">
                <a href="{{ route('admin') }}" class="btn btn-outline-info rounded-pill w-100 mb-3">VOLVER</a>
            </div>
        </aside>

        <main class="admin-content">
            <div class="header-container-gamer shadow-lg mb-4 p-4">
                <h2 class="text-white fw-bold mb-0">MODIFICAR UNIDAD: <span style="color: #4cc9f0;">{{ $user->nickname }}</span></h2>
                <p class="text-info mb-0 small fw-bold text-uppercase">Actualizando base de datos del sistema</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger bg-dark border-danger text-danger rounded-4 mb-4">
                    <ul class="mb-0 fw-bold">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="neon-table-frame p-4">
                <form action="{{ route('update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="label-hud">Nombre(s)</label>
                            <input type="text" name="name" class="form-control input-gamer" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="label-hud">Apellidos</label>
                            <input type="text" name="last_name" class="form-control input-gamer" value="{{ old('last_name', $user->last_name) }}" required>
                        </div>

                        <div class="col-md-12">
                            <label class="label-hud">Correo Institucional</label>
                            <input type="email" name="email" class="form-control input-gamer" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="label-hud">Nickname (Gamer Tag)</label>
                            <input type="text" name="nickname" class="form-control input-gamer" value="{{ old('nickname', $user->nickname) }}" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="label-hud">Matrícula</label>
                            <input type="text" name="matricula" class="form-control input-gamer" value="{{ old('matricula', $user->matricula) }}" required>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-5 justify-content-center">
                        <a href="{{ route('admin') }}" class="btn btn-outline-secondary w-50 rounded-pill fw-bold py-2">CANCELAR</a>
                        <button type="submit" class="btn btn-gamer-success w-50 rounded-pill fw-bold py-2 shadow-lg">GUARDAR CAMBIOS</button>
                    </div>
                </form>
            </div>
        </main>

        <aside class="admin-sidebar-right text-center">
            <div class="mascot-container">
                <img src="{{ asset('assets/img/Halcon3.png') }}" class="img-fluid" style="filter: drop-shadow(0 0 10px #4895ef); transform: scaleX(-1);">
                <div class="mt-4 p-3 bg-dark border border-info rounded-3 shadow">
                    <p class="small text-info mb-0 fw-bold">"Ajustando el equipo para la victoria"</p>
                </div>
            </div>
        </aside>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>