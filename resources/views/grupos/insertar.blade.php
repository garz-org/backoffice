@extends('menu')

@section('content')

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/forms.css') }}">

    <title>Insertar grupo</title>
</head>

<body>
    <span>Insertar Grupo</span>
    <br><br>

    <form class="input-form" action="/grupos/insertar" method="post">
        @csrf
        <label for="nombre">Nombre</label>
        <textarea name="nombre" placeholder="Nombre" rows="1" cols="15"></textarea>

        <label for="biogradia">Descripción</label>
        <textarea name="biografia" placeholder="Biografía" rows="5" cols="30"></textarea>
        
        <label for="foto">Foto</label>
        <input type="file" name="foto" placeholder="Foto">

        <input type="submit" value="Insertar">
    </form>


</body>

</html>

@endsection