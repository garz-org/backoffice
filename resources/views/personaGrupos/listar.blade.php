@extends('menu')

@section('content')

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="" {{ asset('css/style.css')}}>
    <title>Listar persona-grupos</title>
</head>

<body>
    <span>Persona - Grupos</span>
    <br>
    <br>
    @if(Session::Has('mensaje'))
        <h2 style="color: orange">{{ Session::Get('mensaje') }}</h2>
    @endif

    <a href="/personaGrupos/insertar">
        <button>Agregar Persona-Grupo</button>
    </a>
    <br>

    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>persona_id</th>
                <th>grupo_id</th>
                <th>rol_id</th>
                <th>Creación</th>
                <th>Actualización</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($personaGrupos as $pg)
                <tr>
                    <td>{{ $pg->id }}</td>
                    <td>{{ $pg->persona_id }}</td>
                    <td>{{ $pg->grupo_id }}</td>
                    <td>{{ $pg->rol_id }}</td>
                    <td>{{ $pg->created_at }}</td>
                    <td>{{ $pg->updated_at }}</td>
                    <td>
                        <a href="/personaGrupos/modificar/{{ $pg->id }}" title="Editar">⚙️</a>
                        <a href="/personaGrupos/eliminar/{{ $pg->id }}" title="Eliminar">🗑️</a><br>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>





</body>

</html>

@endsection