@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href=""{{ asset('css/style.css')}}>
    <title>Document</title>
</head>
<body>
    <h1>Comentarios</h1>

    @if(Session::Has('mensaje'))
        <h2 style="color: orange">{{ Session::Get('mensaje') }}</h2>
    @endif

    <a href="/comentarios/insertar">Agregar</a><br><br>

    <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Contenido</th>
            <th>ID de Post</th>
            <th>ID de Usuario</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($comentarios as $c)
        <tr>
            <td>{{ $c -> id }}</td>
            <td>{{ $c -> contenido }}</td>
            <td>{{ $c -> post_id }}</td>
            <td>{{ $c -> usuario_id }}</td>
            <td>
                <a href="/comentarios/modificar/{{ $c -> id}}">⚙️</a> <a href="/comentarios/eliminar/{{ $c -> id}}">🗑️</a><br>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>


   

   
</body>
</html>

@endsection