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
    <h1>Insertar Rol</h1>

    <form action="/roles/insertar" method="post">
        @csrf
        <textarea name="rol" placeholder="Rol" rows="1" cols="20"></textarea>

        <input type="submit" value="Insertar">
    </form>

    
</body>
</html>

@endsection