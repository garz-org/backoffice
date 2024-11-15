@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Insertar interaccioón</title>
</head>
<body>
    <h1>Insertar Interacción</h1>

    <form action="/interacciones/insertar" method="post">
        @csrf
        <input type="text" name="publicacion_id" placeholder="publicacion_id">
        <input type="text" name="persona_id" placeholder="persona_id">
        <input type="text" name="like" placeholder="like">

        <input type="submit" value="Insertar">
    </form>

    
</body>
</html>

@endsection