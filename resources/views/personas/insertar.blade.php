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
    <h1>Insertar Persona</h1>

    <form action="/personas/insertar" method="post">
        @csrf
        <input type="text" name="user_id" placeholder="user_id">
        <input type="text" name="nombre" placeholder="Nombre">
        <input type="text" name="apellido" placeholder="apellido">
        <input type="text" name="biografia" placeholder="biografia">
        <input type="file" name="foto" placeholder="foto">
        <input type="text" name="publico" placeholder="publico">

        <input type="submit" value="Insertar">
    </form>

    
</body>
</html>

@endsection