@extends('menu')

@section('content')

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="" {{ asset('css/menu.css')}}>
    <title>Listar personas</title>
</head>

<body>
    <span>Personas</span>
    <br><br>
    @if(Session::Has('mensaje'))
        <h2 style="color: orange">{{ Session::Get('mensaje') }}</h2>
    @endif

    <a href="/personas/insertar">
        <button>Agregar Persona</button>
    </a>
    <br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>user_ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Biografia</th>
                <th>Foto</th>
                <th>Publico</th>
                <th>Creación</th>
                <th>Actualización</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($personas as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td>{{ $p->user_id }}</td>
                    <td>{{ $p->nombre }}</td>
                    <td>{{ $p->apellido }}</td>
                    <td>{{ $p->biografia }}</td>
                    <td>{{ $p->foto }}</td>
                    <td>{{ $p->publico }}</td>
                    <td>{{ $p->created_at }}</td>
                    <td>{{ $p->updated_at }}</td>
                    <td>
                        <a href="/personas/modificar/{{ $p->id }}" title="Editar">⚙️</a>
                        <a href="/personas/eliminar/{{ $p->id }}" title="Eliminar">🗑️</a><br>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>





</body>

</html>

@endsection