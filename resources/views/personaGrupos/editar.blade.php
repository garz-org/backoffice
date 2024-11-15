@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Editar persona-grupos</title>
</head>
<body>
    <h1>Editar persona grupos</h1>

    <form action="/personaGrupos/modificar" method="post">
        @csrf
        <input type="text" name="persona_id" value={{ $personaGrupo -> persona_id }}>
        <input type="text" name="grupo_id" value={{ $personaGrupo -> grupo_id }}>
        <input type="text" name="rol_id" value={{ $personaGrupo -> rol_id }}>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection