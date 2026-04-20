<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Halcones Gaming</title>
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
                <a href="{{ route('perfil') }}" class="btn-top-nav">MI PERFIL</a>
                <a href="{{ route('resultados') }}" class="btn-top-nav">RESULTADOS</a>
                <a href="{{ route('admin') }}" class="btn-top-nav btn-nav-active">ADMINISTRACIÓN</a>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-5 p-4" style="background: rgba(255,255,255,0.03); border-radius: 15px; border: 1px solid rgba(72,149,239,0.1);">
                <div>
                    <h3 class="fw-bold text-white mb-1">GESTIÓN DE USUARIOS</h3>
                    <p class="small text-info mb-0">ADMINISTRA LOS INTEGRANTES DEL CLUB</p>
                </div>
                <a href="{{ route('create') }}" class="btn btn-gamer px-4 py-3" style="border-radius: 10px;">
                    + AGREGAR HALCÓN
                </a>
            </div>

            <div class="neon-table-frame shadow-lg">
                <table class="admin-table-hud text-center">
                    <thead>
                        <tr>
                            <th>Matrícula</th>
                            <th>Nombre Completo</th>
                            <th>Nickname</th>
                            <th>Carrera</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td class="fw-bold text-info">{{ $user->matricula }}</td>
                            <td>{{ $user->name }} {{ $user->last_name }}</td>
                            <td class="text-warning italic">"{{ $user->nickname }}"</td>
                            <td class="small text-white-50">{{ $user->carrera }}</td>
                            <td>
                                <span class="badge {{ $user->role == 'admin' ? 'bg-danger' : 'bg-primary' }} px-3 rounded-pill">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('edit', $user->id) }}" class="btn-action-hud btn-edit-hud">EDITAR</a>
                                    <form action="{{ route('destroy', $user->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action-hud btn-delete-hud" onclick="return confirm('¿Eliminar Halcón?')">ELIMINAR</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @if($users->isEmpty())
                    <div class="p-5 text-center text-muted" style="position: relative; z-index: 3;">
                        <h4>No hay Halcones registrados.</h4>
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>