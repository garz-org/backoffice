@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Editar comentario</title>
</head>
<body>
    <h1>Editar comentario</h1>

    <form action="/comentarios/modificar" method="post">
        @csrf
        <input type="hidden" name="id" value={{ $comentario -> id }}>
        <input type="text" name="persona_id" value={{ $comentario -> persona_id }}>
        <input type="text" name="publicacion_id" value={{ $comentario -> publicacion_id }}>
        <input type="text" name="contenido" value={{ $comentario -> contenido }}>
        <input type="text" name="comentario_id" value={{ $comentario -> comentario_id }}>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection