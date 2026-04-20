<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Torneos - Halcones Gaming</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="halcones-layout">
    
    <div class="admin-wrapper">
        
        <aside class="admin-sidebar text-center">
    <img src="{{ asset('assets/img/LogoHG.png') }}" class="img-fluid mb-4 shadow-lg" style="max-width: 180px; filter: drop-shadow(0 0 10px #4895ef);">
    <h1 class="main-title-gamer" style="font-size: 1.8rem;">HALCONES GAMING</h1>
    
    <hr class="border-secondary my-4 w-100">
    
    <div class="mt-auto w-100 px-3">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger rounded-pill w-100 fw-bold">
                CERRAR SESIÓN
            </button>
        </form>
    </div>
</aside>

        <main class="admin-content">
            
            <div class="top-nav-gamer">
                <a href="{{ route('conocenos') }}" class="btn-top-nav btn-blue-glow">CONÓCENOS</a>
                <a href="{{ route('torneos') }}" class="btn-top-nav btn-nav-active">TORNEOS</a>
                <a href="{{ route('perfil') }}" class="btn-top-nav">MI PERFIL</a>
                <a href="{{ route('resultados') }}" class="btn-top-nav">RESULTADOS</a>
                @can('admin-only')
                    <a href="{{ route('admin') }}" class="btn-top-nav" style="border-color: #4895ef;">ADMINISTRACIÓN</a>
                @endcan
            </div>

            <div class="header-container-gamer shadow-lg">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <h2 class="text-white fw-bold mb-1" style="letter-spacing: 2px;">REGISTRO DE TORNEOS</h2>
                        <p class="text-info mb-0 small fw-bold">GESTIÓN DE COMPETENCIAS ACTIVAS</p>
                    </div>
                    <div class="col-md-5 text-end">
                        @can('admin-only')
                            <button type="button" class="btn btn-gamer-success px-5 py-3 fs-5" data-bs-toggle="modal" data-bs-target="#modalTorneo">
                                + AGREGAR TORNEO
                            </button>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="neon-table-frame shadow-lg">
                <table class="admin-table-hud text-center">
                    <thead>
                        <tr>
                            <th class="py-4">TORNEO</th>
                            <th class="py-4">EQUIPO</th>
                            <th class="py-4">FECHA</th>
                            <th class="py-4">JUEGO</th>
                            <th class="py-4">LÍDER</th>
                            @can('admin-only')
                                <th class="py-4">ACCIONES</th>
                            @endcan
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($torneos as $torneo)
                            <tr>
                                <td class="fw-bold text-white">{{ $torneo->nombre }}</td>
                                <td class="text-info fw-bold">{{ $torneo->equipo }}</td>
                                <td class="text-white-50">{{ $torneo->fecha }}</td>
                                <td class="text-warning">"{{ $torneo->juego }}"</td>
                                <td>{{ $torneo->descripcion }}</td> 
                                @can('admin-only')
                                    <td>
                                        <form action="{{ route('torneos.destroy', $torneo->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action-hud btn-delete-hud" onclick="return confirm('¿Deseas dar de baja este torneo?')">
                                                DAR DE BAJA
                                            </button>
                                        </form>
                                    </td>
                                @endcan
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ auth()->user()->can('admin-only') ? '6' : '5' }}" class="py-5 text-center text-muted fs-4">
                                    No hay torneos registrados en el sistema.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="modal fade" id="modalTorneo" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-dark border-info shadow-lg" style="border: 2px solid #44ff66 !important; background: #0a0a0a !important;">
                        <div class="modal-header border-secondary">
                            <h5 class="modal-title text-white fw-bold">NUEVA COMPETENCIA</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ route('torneos.store') }}" method="POST">
                            @csrf
                            <div class="modal-body text-start">
                                <div class="mb-3">
                                    <label class="text-info small fw-bold">NOMBRE DEL TORNEO</label>
                                    <input type="text" name="nombre" class="form-control bg-black text-white border-secondary" required>
                                </div>
                                <div class="mb-3">
                                    <label class="text-info small fw-bold">EQUIPO</label>
                                    <input type="text" name="equipo" class="form-control bg-black text-white border-secondary" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="text-info small fw-bold">FECHA</label>
                                        <input type="date" name="fecha" class="form-control bg-black text-white border-secondary" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="text-info small fw-bold">JUEGO</label>
                                        <input type="text" name="juego" class="form-control bg-black text-white border-secondary" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="text-info small fw-bold">LÍDER / DESCRIPCIÓN</label>
                                    <textarea name="descripcion" class="form-control bg-black text-white border-secondary" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-secondary">
                                <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">CANCELAR</button>
                                <button type="submit" class="btn btn-gamer-success px-4">GUARDAR TORNEO</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>

        <aside class="admin-sidebar-right text-center">
            <div class="mascot-container">
                <img src="{{ asset('assets/img/Halcon3.png') }}" alt="Halcón Gamer">
                <div class="mt-4 p-3 bg-dark border border-primary rounded-3" style="background: rgba(87, 49, 49, 0.6) !important; backdrop-filter: blur(5px);">
                    <p class="small text-white mb-0 italic opacity-75">
                        "La perseverancia,<br>No apagara nuestra llama"
                    </p>
                </div>
            </div>
        </aside>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>