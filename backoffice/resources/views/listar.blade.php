<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Posts</h1>

    @if(Session::Has('mensaje'))
        <h2 style="color: orange">{{ Session::Get('mensaje') }}</h2>
    @endif

    <a href="/insertar">Agregar</a><br><br>

    <b>ID - Contenido - Publico - Usuario_ID</b><br>
    @foreach($posts as $p)
        {{ $p -> id }} - {{ $p -> contenido }} - {{ $p -> publico }} - {{ $p -> usuario_id }} <a href="/eliminar/{{ $p -> id}}">Eliminar</a> <a href="/modificar/{{ $p -> id}}">Modificar</a><br>
    @endforeach

   
</body>
</html>