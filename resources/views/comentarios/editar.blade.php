@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/forms.css') }}" >
    <title>Editar comentario</title>
</head>
<body>
    <span>Editar comentario</span>
<br><br>
    <form class="input-form" action="/comentarios/modificar" method="post">
        @csrf
        <input type="hidden" name="id" value={{ $comentario -> id }}>

        <label for="persona_id">ID de persona</label>
        <input type="text" name="persona_id" value={{ $comentario -> persona_id }}>
        
        <label for="publicacion_id">ID de publicación</label>
        <input type="text" name="publicacion_id" value={{ $comentario -> publicacion_id }}>

        <label for="contenido">Contenido</label>
        <input type="text" name="contenido" value={{ $comentario -> contenido }}>
        
        <label for="comentario_id">ID de comentario</label>
        <input type="text" name="comentario_id" value={{ $comentario -> comentario_id }}>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection