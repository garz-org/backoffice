@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/forms.css') }}" >
    <title>Document</title>
</head>
<body>
    <h1>Insertar Persona</h1>

    <form action="/personaGrupos/insertar" method="post">
        @csrf
        <input type="text" name="persona_id" placeholder="persona_id">
        <input type="text" name="grupo_id" placeholder="grupo_id">
        <input type="text" name="rol_id" placeholder="rol_id">

        <input type="submit" value="Insertar">
    </form>

    
</body>
</html>

@endsection