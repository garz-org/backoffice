<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/style.css') }}" >
</head>

<body>
    <div class="main-container">
        <div class="admin-panel">
            <h1>PinEat</h1>
            <h1>BackOffice</h1>
            <a href="/publicaciones/listar"><div class="menu-item">Publicaciones</div></a>
            <a href="/comentarios/listar"><div class="menu-item">Comentarios</div></a>
            <a href="/interacciones/listar"><div class="menu-item">Interacciones</div></a>
            <a href="/grupos/listar"><div class="menu-item">Grupos</div></a>
            <a href="/roles/listar"><div class="menu-item">Roles</div></a>
            <a href="/personaGrupos/listar"><div class="menu-item">Persona Grupos</div></a>
            <a href="/personas/listar"><div class="menu-item">Personas</div></a>

            
            @if(Auth::check())
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="menu-item" type="submit">Logout</button>
            </form>            
            @endif
        </div>
        <div class="content-container">
            @yield('content')
        </div>
    </div>
</body>

</html>