<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - Halcones Gaming</title>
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
                <a href="{{ route('torneos') }}" class="btn-top-nav">TORNEOS</a>
                <a href="{{ route('perfil') }}" class="btn-top-nav btn-nav-active">MI PERFIL</a>
                <a href="{{ route('resultados') }}" class="btn-top-nav">RESULTADOS</a>
                @can('admin-only')
                    <a href="{{ route('admin') }}" class="btn-top-nav" style="border-color: #4895ef;">ADMINISTRACIÓN</a>
                @endcan
            </div>

            <div class="header-container-gamer shadow-lg mb-4">
                <h2 class="text-white fw-bold mb-1" style="letter-spacing: 2px;">MI INFORMACIÓN COMPLETA</h2>
                <p class="text-info mb-0 small fw-bold">ID DE JUGADOR: {{ Auth::user()->matricula }}</p>
            </div>

            @if(session('success'))
                <div class="alert alert-success bg-dark text-success border-success rounded-pill text-center fw-bold mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('perfil.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-12">
                        <div class="p-4 bg-dark rounded-4 shadow-sm" style="background: rgba(10, 10, 10, 0.8) !important; border-left: 5px solid #4895ef;">
                            <label class="badge bg-primary rounded-pill px-3 mb-2 text-uppercase" style="letter-spacing: 1px;">Nombre Completo</label>
                            <input type="text" name="name" class="form-control bg-transparent text-white border-0 fs-5" 
                                   value="{{ Auth::user()->name }}" style="box-shadow: none;">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-4 bg-dark rounded-4 h-100 shadow-sm" style="background: rgba(10, 10, 10, 0.8) !important; border-left: 5px solid #4895ef;">
                            <label class="badge bg-primary rounded-pill px-3 mb-2 text-uppercase" style="letter-spacing: 1px;">Nickname (Gamer Tag)</label>
                            <input type="text" name="nickname" class="form-control bg-transparent text-white border-0 fs-5" 
                                   value="{{ Auth::user()->nickname }}" style="box-shadow: none;">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-4 bg-dark rounded-4 h-100 shadow-sm" style="background: rgba(10, 10, 10, 0.8) !important; border-left: 5px solid #6c757d;">
                            <label class="badge bg-secondary rounded-pill px-3 mb-2 text-uppercase" style="letter-spacing: 1px;">Matrícula (Solo lectura)</label>
                            <input type="text" class="form-control bg-transparent text-white-50 border-0 fs-5" 
                                   value="{{ Auth::user()->matricula }}" readonly style="box-shadow: none;">
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="p-4 bg-dark rounded-4 shadow-sm" style="background: rgba(10, 10, 10, 0.8) !important; border-left: 5px solid #4895ef;">
                            <label class="badge bg-primary rounded-pill px-3 mb-2 text-uppercase" style="letter-spacing: 1px;">Carrera Universitaria</label>
                            <select name="carrera" class="form-select bg-transparent text-white border-0 fs-5" style="box-shadow: none;">
                                <option value="ENTORNOS VIRTUALES Y NEGOCIOS DIGITALES" {{ Auth::user()->carrera == 'ENTORNOS VIRTUALES Y NEGOCIOS DIGITALES' ? 'selected' : '' }}>
                                    ENTORNOS VIRTUALES Y NEGOCIOS DIGITALES
                                </option>
                                <option value="MERCADOTECNIA" {{ Auth::user()->carrera == 'MERCADOTECNIA' ? 'selected' : '' }}>
                                    MERCADOTECNIA
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="mt-5 text-center">
                    |
                </div>
            </form>
        </main>

        <aside class="admin-sidebar-right text-center">
            <div class="mascot-container">
                <img src="{{ asset('assets/img/Halcon3.png') }}" alt="Halcón Gamer">
                <div class="mt-4 p-3 bg-dark border border-primary rounded-3" style="background: rgba(0,0,0,0.6) !important; backdrop-filter: blur(5px);">
                    <p class="small text-white mb-0 italic opacity-75">
                        "Your stats define you,<br>Your skills refine you"
                    </p>
                </div>
            </div>
        </aside>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>