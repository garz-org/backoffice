@extends('menu')

@section('content')

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/forms.css') }}">
    <title>Editar publicación</title>
</head>

<body>
    <span>Editar publicaciones</span>
<br><br>
    <form class="input-form" action="/publicaciones/modificar" method="post">
        @csrf
        <input type="hidden" name="id" value={{ $publicacion->id }}>

        <label for="persona_id">ID de persona</label>
        <input type="text" name="persona_id" value={{ $publicacion->persona_id }}>
        
        <label for="contenido"></label>
        <textarea type="text" name="contenido" value={{ $publicacion->contenido }}></textarea>
        
        <label for="tipo">Tipo de Publicación</label>
        <input type="text" name="tipo" value={{ $publicacion->tipo }}>
        
        <label for="url">URL de publicación</label>
        <input type="text" name="url" value={{ $publicacion->url }}>

        <input type="submit" value="Modificar">
    </form>


</body>

</html>

@endsection