@extends('menu')

@section('content')

<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/insertar.css') }}" >
    <title>Insertar Publicación</title>
</head>
<body>
    <span>Insertar Publicación</span>

    <form class="input-form" action="/publicaciones/insertar" method="POST">
        @csrf

        <label for="persona_id">Persona ID</label>
        <input type="text" id="persona_id" name="persona_id" placeholder="Ingrese persona_id" required>

        <label for="contenido">Contenido</label>
        <textarea id="contenido" name="contenido" placeholder="Escriba el contenido" rows="3" cols="20" required></textarea>

        <label for="tipo">Tipo</label>
        <input type="text" id="tipo" name="tipo" placeholder="Ingrese tipo" required>

        <label for="url">URL</label>
        <input type="text" id="url" name="url" placeholder="Ingrese URL" required>

        <input type="submit" value="Insertar">
    </form>

</body>
</html>

@endsection
