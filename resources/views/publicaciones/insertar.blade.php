@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <span>Insertar Publicacion</span>

    <form action="/publicaciones/insertar" method="publicacion">
        @csrf
        <input type="text" name="persona_id" placeholder="persona_id">
        <textarea name="contenido" placeholder="Contenido" rows="3" cols="20"></textarea>
        <input type="text" name="tipo" placeholder="tipo">
        <input type="text" name="url" placeholder="url">

        <input type="submit" value="Insertar">
    </form>

    
</body>
</html>

@endsection