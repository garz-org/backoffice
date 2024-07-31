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
    <h1>Editar posts</h1>

    <form action="/posts/modificar" method="post">
        @csrf
        <input type="hidden" name="id" value={{ $post -> id }}>
        <input type="text" name="contenido" value={{ $post -> contenido }}>
        <input type="text" name="publico" value={{ $post -> publico }}>
        <input type="text" name="usuario_id" value={{ $post -> usuario_id }}>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection