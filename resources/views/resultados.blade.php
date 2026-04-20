<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados - Halcones Gaming</title>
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
                <a href="{{ route('conocenos') }}" class="btn-top-nav">CONÓCENOS</a>
                <a href="{{ route('torneos') }}" class="btn-top-nav">TORNEOS</a>
                <a href="{{ route('perfil') }}" class="btn-top-nav">MI PERFIL</a>
                <a href="{{ route('resultados') }}" class="btn-top-nav btn-nav-active">RESULTADOS</a>
                @can('admin-only')
                    <a href="{{ route('admin') }}" class="btn-top-nav" style="border-color: #4895ef;">ADMINISTRACIÓN</a>
                @endcan
            </div>

            <div class="header-container-gamer d-flex justify-content-between align-items-center shadow-lg mb-4 p-4">
                <div>
                    <h2 class="text-white fw-bold mb-0" style="letter-spacing: 2px;">RESULTADOS DE ENCUENTROS</h2>
                    <p class="text-info mb-0 small fw-bold text-uppercase">Historial de Victoria y Honor</p>
                </div>
                @can('admin-only')
                    <button class="btn btn-gamer-success px-4 py-2 rounded-pill shadow" data-bs-toggle="modal" data-bs-target="#modalResultado">
                        + PUBLICAR GANADORES
                    </button>
                @endcan
            </div>

            <div class="neon-table-frame">
                <table class="admin-table-hud text-center">
                    <thead>
                        <tr>
                            <th>Torneo</th>
                            <th>Juego</th>
                            <th>🥇 1er Lugar</th>
                            <th>🥈 2do Lugar</th>
                            <th>🥉 3er Lugar</th>
                            <th>Premio</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resultados as $res)
                            <tr>
                                <td class="fw-bold">{{ $res->torneo_nombre }}</td>
                                <td><span class="badge bg-primary bg-opacity-25 border border-primary text-info">{{ $res->juego }}</span></td>
                                <td class="text-warning fw-bold fs-5">{{ $res->primero }}</td>
                                <td class="text-white-50">{{ $res->segundo }}</td>
                                <td class="text-white-50">{{ $res->tercero ?? 'N/A' }}</td>
                                <td class="text-success fw-bold">{{ $res->premio ?? 'Diploma' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-5 text-white-50 italic">No hay resultados registrados en el sistema aún.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>

        <aside class="admin-sidebar-right text-center">
            <div class="mascot-container">
                <img src="{{ asset('assets/img/Halcon3.png') }}" alt="Halcón Ganador" class="img-fluid">
                <div class="mt-4 p-3 bg-dark border border-warning rounded-3 shadow" style="background: rgba(0,0,0,0.6) !important; backdrop-filter: blur(5px);">
                    <p class="small text-warning mb-0 fw-bold text-uppercase" style="letter-spacing: 1px;">
                        "La gloria es para los<br>que nunca se rinden"
                    </p>
                </div>
            </div>
        </aside>
    </div>

    @can('admin-only')
    <div class="modal fade" id="modalResultado" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-info shadow-lg" style="background: #0a0a0a; border-radius: 20px;">
                <form action="{{ route('resultados.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-secondary border-opacity-25">
                        <h5 class="modal-title fw-bold text-info text-uppercase" style="letter-spacing: 2px;">🏆 Registrar Podio</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4 text-white">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="label-hud">Nombre del Torneo</label>
                                <input type="text" name="torneo_nombre" class="form-control input-gamer" placeholder="Ej: Copa Verano" required>
                            </div>
                            <div class="col-md-6">
                                <label class="label-hud">Juego</label>
                                <input type="text" name="juego" class="form-control input-gamer" placeholder="Ej: Free Fire" required>
                            </div>
                            <div class="col-12">
                                <label class="label-hud text-warning">🥇 Primer Lugar (Campeón)</label>
                                <input type="text" name="primero" class="form-control input-gamer border-warning" placeholder="Nombre del jugador/equipo" required>
                            </div>
                            <div class="col-12">
                                <label class="label-hud text-secondary">🥈 Segundo Lugar</label>
                                <input type="text" name="segundo" class="form-control input-gamer" placeholder="Nombre del jugador/equipo" required>
                            </div>
                            <div class="col-12">
                                <label class="label-hud" style="color: #cd7f32;">🥉 Tercer Lugar</label>
                                <input type="text" name="tercero" class="form-control input-gamer" placeholder="Opcional">
                            </div>
                            <div class="col-12">
                                <label class="label-hud text-success">Premio / Observaciones</label>
                                <input type="text" name="premio" class="form-control input-gamer border-success" placeholder="Ej: Mouse Gamer + Tarjeta Regalo">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pb-4">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">CANCELAR</button>
                        <button type="submit" class="btn btn-gamer-success rounded-pill px-4 fw-bold">PUBLICAR RESULTADOS</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endcan

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>