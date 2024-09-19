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
    <h1>Editar interacción</h1>

    <form action="/interacciones/modificar" method="post">
        @csrf
        <input type="text" name="persona_id" value={{ $personaGrupo -> persona_id }}>
        <input type="text" name="publicacion_id" value={{ $personaGrupo -> publicacion_id }}>
        <input type="text" name="like" value={{ $personaGrupo -> like }}>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection