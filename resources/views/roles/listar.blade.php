@extends('menu')

@section('content')

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="" {{ asset('css/menu.css')}}>
    <title>Document</title>
</head>

<body>
    <span>Roles</span>
    <br>
    <br>
    @if(Session::Has('mensaje'))
        <h2 style="color: orange">{{ Session::Get('mensaje') }}</h2>
    @endif

    <a href="/roles/insertar">
        <button>
            Agregar rol
        </button>
    </a>
    <br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Creación</th>
                <th>Actualización</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $r)
                <tr>
                    <td>{{ $r->id }}</td>
                    <td>{{ $r->rol }}</td>
                    <td>{{ $r->created_at }}</td>
                    <td>{{ $r->updated_at }}</td>
                    <td>
                        <a href="/roles/modificar/{{ $r->id }}" title="Editar">⚙️</a>
                        <a href="/roles/eliminar/{{ $r->id }}" title="Eliminar">🗑️</a><br>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>





</body>

</html>

@endsection