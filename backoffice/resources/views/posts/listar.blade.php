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
    <h1>Posts</h1>

    @if(Session::Has('mensaje'))
        <h2 style="color: orange">{{ Session::Get('mensaje') }}</h2>
    @endif

    <a href="/posts/insertar">Agregar</a><br><br>

    <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Contenido</th>
            <th>Publico</th>
            <th>ID de Usuario</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($posts as $p)
        <tr>
            <td>{{ $p -> id }}</td>
            <td>{{ $p -> contenido }}</td>
            <td>{{ $p -> publico }}</td>
            <td>{{ $p -> usuario_id }}</td>
            <td>
                <a href="/posts/modificar/{{ $p -> id}}">⚙️</a> <a href="/posts/eliminar/{{ $p -> id}}">🗑️</a><br>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>


   

   
</body>
</html>

@endsection