@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href=""{{ asset('css/menu.css')}}>
    <title>Listar comentarios</title>
</head>
<body>
    <span>Comentarios</span>

    @if(Session::Has('mensaje'))
        <h2 style="color: orange">{{ Session::Get('mensaje') }}</h2>
    @endif

    <br>
    <br>
    <a href="/comentarios/insertar">
        <button>
            Agregar comentario
        </button>    
    </a>
    <br>

    <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>ID de Publicacion</th>
            <th>ID de Persona</th>
            <th>Contenido</th>
            <th>ID de Comentario</th>
            <th>Creación</th>
            <th>Actualización</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    @foreach($comentarios as $c)
        <tr>
            <td>{{ $c -> id }}</td>
            <td>{{ $c -> publicacion_id }}</td>
            <td>{{ $c -> persona_id }}</td>
            <td>{{ $c -> contenido }}</td>
            <td>{{ $c -> comentario_id }}</td>
            <td>{{ $c -> created_at }}</td>
            <td>{{ $c -> updated_at }}</td>
            <td>
                <a href="/comentarios/modificar/{{ $c -> id}}" title="Editar">⚙️</a> 
                <a href="/comentarios/eliminar/{{ $c -> id}}" title="Eliminar">🗑️</a>
                <br>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>


   

   
</body>
</html>

@endsection