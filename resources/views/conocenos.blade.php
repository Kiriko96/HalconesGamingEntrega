<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conócenos - Halcones Gaming</title>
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
                <a href="{{ route('conocenos') }}" class="btn-top-nav btn-nav-active">CONÓCENOS</a>
                <a href="{{ route('torneos') }}" class="btn-top-nav">TORNEOS</a>
                <a href="{{ route('perfil') }}" class="btn-top-nav">MI PERFIL</a>
                <a href="{{ route('resultados') }}" class="btn-top-nav">RESULTADOS</a>
                @can('admin-only')
                    <a href="{{ route('admin') }}" class="btn-top-nav" style="border-color: #4895ef;">ADMINISTRACIÓN</a>
                @endcan
            </div>

            <div class="header-container-gamer shadow-lg mb-5 p-4">
                <h2 class="text-white fw-bold mb-0" style="letter-spacing: 2px;">CENTRO DE CONEXIÓN</h2>
                <p class="text-info mb-0 small fw-bold text-uppercase">Nuestra presencia en el multiverso digital</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <h3 class="label-hud mb-4 fs-4" style="color: var(--secondary-glow);">REDES SOCIALES OFICIALES</h3>
                    <div class="d-flex flex-column gap-3">
                        @php
                            $redes = [
                                ['img' => 'DS.png', 'name' => 'DISCORD', 'user' => 'HALCONES GAMING'],
                                ['img' => 'FB.png', 'name' => 'FACEBOOK', 'user' => 'HALCONES UTP'],
                                ['img' => 'IG.png', 'name' => 'INSTAGRAM', 'user' => '@HG_OFICIAL'],
                                ['img' => 'TW.png', 'name' => 'TWITTER', 'user' => '@HALCONES_GG'],
                                ['img' => 'TK.png', 'name' => 'TIKTOK', 'user' => '@HALCONES_UTP']
                            ];
                        @endphp

                        @foreach($redes as $red)
                        <div class="d-flex align-items-center p-3 rounded-3 border border-secondary border-opacity-25 bg-dark bg-opacity-50 shadow-sm hover-glow" style="transition: 0.3s;">
                            <img src="{{ asset('assets/img/'.$red['img']) }}" class="me-3 shadow-sm" style="width: 50px; height: 50px; object-fit: contain;">
                            <div>
                                <span class="d-block small text-info fw-bold">{{ $red['name'] }}</span>
                                <span class="h5 mb-0 text-white">{{ $red['user'] }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5">
                    <h3 class="label-hud mb-4 fs-4 text-center">COMUNIDAD Y APOYO</h3>
                    <div class="row g-4">
                        <div class="col-12 text-center">
                            <b class="text-white-50 text-uppercase small mb-2 d-block">Líder del Club</b>
                            <div class="rounded-4 shadow-lg border border-primary border-opacity-25 d-flex align-items-center justify-content-center" 
                                 style="height: 180px; background: linear-gradient(135deg, rgba(72,149,239,0.1), rgba(0,0,0,0.8));">
                                <span class="text-info fw-bold">ESPACIO PARA FOTO</span>
                            </div>
                        </div>
                        <div class="col-12 text-center">
                            <b class="text-white-50 text-uppercase small mb-2 d-block">Socio Estratégico</b>
                            <div class="rounded-4 shadow-lg border border-danger border-opacity-25 d-flex align-items-center justify-content-center" 
                                 style="height: 180px; background: linear-gradient(135deg, rgba(247,37,133,0.1), rgba(0,0,0,0.8));">
                                <span class="text-danger fw-bold">LOGO PATROCINIO</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <aside class="admin-sidebar-right text-center">
            <div class="mascot-container">
                <img src="{{ asset('assets/img/Halcon4.png') }}" alt="Halcón Informativo" class="img-fluid" style="filter: drop-shadow(0 0 15px rgba(76, 201, 240, 0.4));">
                <div class="mt-4 p-3 bg-dark border border-info rounded-3 shadow" style="background: rgba(0,0,0,0.6) !important; backdrop-filter: blur(5px);">
                    <p class="small text-info mb-0 fw-bold text-uppercase" style="letter-spacing: 1px;">
                        ¿Tienes dudas?<br>¡Únete a la bandada!
                    </p>
                </div>
            </div>
        </aside>
    </div>

    <style>
        .hover-glow:hover {
            border-color: var(--primary-glow) !important;
            box-shadow: 0 0 15px rgba(72, 149, 239, 0.2) !important;
            transform: translateX(10px);
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>