@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Editar publicación</title>
</head>
<body>
    <h1>Editar publicaciones</h1>

    <form action="/publicaciones/modificar" method="post">
        @csrf
        <input type="hidden" name="id" value={{ $publicacion -> id }}>
        <input type="text" name="persona_id" value={{ $publicacion -> persona_id }}>
        <input type="text" name="contenido" value={{ $publicacion -> contenido }}>
        <input type="text" name="tipo" value={{ $publicacion -> tipo }}>
        <input type="text" name="url" value={{ $publicacion -> url }}>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection