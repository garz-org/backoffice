@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/insertar.css') }}">
    <title>Insertar interaccion</title>
</head>
<body>
    <span>Insertar Interacción</span>

    <form class="input-form" action="/interacciones/insertar" method="post" >
        @csrf
        <label for="publicacion_id"> ID de publicación</label>
        <input type="text" name="publicacion_id">
        
        <label for="persona_id">ID de persona</label>
        <input type="text" name="persona_id">

        <label for="like">Like</label>
        <input type="text" name="like">

        <input type="submit" value="Insertar">
    </form>

    
</body>
</html>

@endsection