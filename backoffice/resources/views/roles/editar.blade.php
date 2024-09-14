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
    <h1>Editar Rol</h1>

    <form action="/roles/modificar" method="post">
        @csrf
        <input type="hidden" name="id" value={{ $rol -> id }}>
        <textarea name="rol" placeholder="Rol" rows="1" cols="20">{{ $rol->rol }}</textarea>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection