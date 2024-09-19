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
    <h1>Insertar Comentario</h1>

    <form action="/comentarios/insertar" method="post">
        @csrf
        <input type="text" name="publicacion_id" placeholder="Publicacion_id">
        <input type="text" name="persona_id" placeholder="Persona_Id">
        <input type="text" name="contenido" placeholder="Contenido">
        <input type="text" name="comentario_id" placeholder="Comentario_id">

        <input type="submit" value="Insertar">
    </form>

    
</body>
</html>

@endsection