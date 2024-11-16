@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/forms.css') }}" >
    <title>Insertar persona</title>
</head>
<body>
    <span>Insertar Persona</span>

    <form class="input-form" action="/personas/insertar" method="post">
        @csrf
        <label for="user_id">ID de usuario</label>
        <input type="text" name="user_id">

        <label for="nombre">Nombre</label>
        <input type="text" name="nombre">
        
        <label for="apellido">Apellido</label>
        <input type="text" name="apellido">

        <label for="biografia">Biografía</label>
        <input type="text" name="biografia">
        
        <label for="foto">Foto</label>
        <input type="file" name="foto">
        
        <label for="publico">Público</label>
        <input type="text" name="publico">

        <input type="submit" value="Insertar">
    </form>

    
</body>
</html>

@endsection