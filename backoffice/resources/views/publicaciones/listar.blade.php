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
    <h1>publicaciones</h1>

    @if(Session::Has('mensaje'))
        <h2 style="color: orange">{{ Session::Get('mensaje') }}</h2>
    @endif

    <a href="/publicaciones/insertar">Agregar</a><br><br>

    <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>persona_id</th>
            <th>Contenido</th>
            <th>Tipo</th>
            <th>url</th>
            <th>Creación</th>
            <th>Actualización</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($publicaciones as $p)
        <tr>
            <td>{{ $p -> id }}</td>
            <td>{{ $p -> persona_id }}</td>
            <td>{{ $p -> contenido }}</td>
            <td>{{ $p -> tipo }}</td>
            <td>{{ $p -> url }}</td>
            <td>{{ $p -> created_at }}</td>
            <td>{{ $p -> updated_at }}</td>

            <td>
                <a href="/publicaciones/modificar/{{ $p -> id}}">⚙️</a> <a href="/publicaciones/eliminar/{{ $p -> id}}">🗑️</a><br>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>


   

   
</body>
</html>

@endsection