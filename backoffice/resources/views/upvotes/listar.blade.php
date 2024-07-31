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
    <h1>Upvotes</h1>

    @if(Session::Has('mensaje'))
        <h2 style="color: orange">{{ Session::Get('mensaje') }}</h2>
    @endif

    <a href="/upvotes/insertar">Agregar</a><br><br>

    <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Upvote</th>
            <th>ID de Post</th>
            <th>ID de Usuario</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($upvotes as $u)
        <tr>
            <td>{{ $u -> id }}</td>
            <td>{{ $u -> upvote }}</td>
            <td>{{ $u -> post_id }}</td>
            <td>{{ $u -> usuario_id }}</td>
            <td>
                <a href="/upvotes/modificar/{{ $u -> id }}">⚙️</a> 
                <a href="/upvotes/eliminar/{{ $u -> id }}">🗑️</a><br>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>


   

   
</body>
</html>

@endsection