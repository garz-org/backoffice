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
            <div class="menu-item"><a href="/posts/listar">Posts</a></div>
            <div class="menu-item"><a href="/comentarios/listar">Comentarios</a></div>
            <div class="menu-item"><a href="/upvotes/listar">Upvotes</a></div>
        </div>
        <div class="content-container">
            @yield('content')
        </div>
    </div>
</body>

</html>