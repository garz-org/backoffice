@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/forms.css') }}">
    <title>Editar persona-grupos</title>
</head>
<body>
    <span>Editar persona grupo</span>
<br><br>
    <form class="input-form" action="/personaGrupos/modificar" method="post">
        @csrf
        <label for="persona_id">ID de persona</label>
        <input type="text" name="persona_id" value={{ $personaGrupo -> persona_id }}>
        
        <label for="grupo_id">ID de grupo</label>
        <input type="text" name="grupo_id" value={{ $personaGrupo -> grupo_id }}>

        <label for="rol_id">ID de rol</label>
        <input type="text" name="rol_id" value={{ $personaGrupo -> rol_id }}>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection