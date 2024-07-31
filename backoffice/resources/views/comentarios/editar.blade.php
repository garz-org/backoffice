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
    <h1>Editar comentarios</h1>

    <form action="/comentarios/modificar" method="post">
        @csrf
        <input type="hidden" name="id" value={{ $comentario -> id }}>
        <input type="text" name="contenido" value={{ $comentario -> contenido }}>
        <input type="text" name="post_id" value={{ $comentario -> publico }}>
        <input type="text" name="usuario_id" value={{ $comentario -> usuario_id }}>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection