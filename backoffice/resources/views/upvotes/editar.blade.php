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

    <form action="/upvotes/modificar" method="post">
        @csrf
        <input type="hidden" name="id" value={{ $upvote -> id }}>
        <input type="text" name="upvote" value={{ $upvote -> upvote }}>
        <input type="text" name="post_id" value={{ $upvote -> post_id }}>
        <input type="text" name="usuario_id" value={{ $upvote -> usuario_id }}>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection