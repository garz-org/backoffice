@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href=""{{ asset('css/menu.css')}}>
    <title>Listar grupos</title>
</head>
<body>
    <span>Grupos</span>

    @if(Session::Has('mensaje'))
        <h2 style="color: orange">{{ Session::Get('mensaje') }}</h2>
    @endif
<br>
<br>
        <a href="/grupos/insertar">
            <button>
                Agregar grupo
            </button>
        </a>
        <br>

    <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Biografia</th>
            <th>Foto</th>
            <th>Creación</th>
            <th>Actualización</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($grupos as $g)
        <tr>
            <td>{{ $g -> id }}</td>
            <td>{{ $g -> nombre }}</td>
            <td>{{ $g -> biografia }}</td>
            <td>{{ $g -> foto }}</td>
            <td>{{ $g -> created_at }}</td>
            <td>{{ $g -> updated_at }}</td>
            <td>
                <a href="/grupos/modificar/{{ $g -> id }}" title="Editar">⚙️</a> 
                <a href="/grupos/eliminar/{{ $g -> id }}" title="Eliminar">🗑️</a><br>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>


   

   
</body>
</html>

@endsection