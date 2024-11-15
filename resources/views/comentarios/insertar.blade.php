@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/insertar.css') }}" >
    <title>Insertar comentario</title>
</head>
<body>
    <span>Insertar Comentario</span>

    <form action="/comentarios/insertar" method="post" class="input-form">
        @csrf
        <label for="publicacion_id">Publicación ID</label>
        <input type="text" name="publicacion_id">

        <label for="persona_id">Persona ID</label>
        <input type="text" name="persona_id">

        <label for="contenido">Contenido</label>
        <textarea type="text" name="contenido" rows="3" cols="20"></textarea>
        
        <label for="comentario_id">Comentario ID</label>
        <input type="text" name="comentario_id">

        <input type="submit" value="Insertar">
    </form>

    
</body>
</html>

@endsection