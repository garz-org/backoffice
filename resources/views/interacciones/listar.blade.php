@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href=""{{ asset('css/style.css')}}>
    <title>Listar interacciones</title>
</head>
<body>
    <span>Interacciones</span>

    @if(Session::Has('mensaje'))
        <h2 style="color: orange">{{ Session::Get('mensaje') }}</h2>
    @endif

    <br>
    <br>
        <a href="/interacciones/insertar">
            <button>Agregar interacción</button>
        </a>
    <br>
    <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>ID de la Publicación</th>
            <th>ID de la Persona</th>
            <th>Like</th>
            <th>Creación</th>
            <th>Actualización</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($interactuan as $i)
        <tr>
            <td>{{ $i -> id }}</td>
            <td>{{ $i -> publicacion_id }}</td>
            <td>{{ $i -> persona_id }}</td>
            <td>{{ $i -> like }}</td>
            <td>{{ $i -> created_at }}</td>
            <td>{{ $i -> updated_at }}</td>
            <td>
                <a href="/interacciones/modificar/{{ $i -> id }}" title="Editar">⚙️</a> 
                <a href="/interacciones/eliminar/{{ $i -> id }}" title="Eliminar">🗑️</a>
                <br>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>


   

   
</body>
</html>

@endsection