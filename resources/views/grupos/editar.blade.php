@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/forms.css') }}" >
    <title>Editar grupo</title>
</head>
<body>
    <span>Editar grupo</span>

    <br><br>
    <form class="input-form" action="/grupos/modificar" method="post">
        @csrf
        <input type="hidden" name="id" value={{ $grupo -> id }}>

        <label for="nombre">Nombre</label>
        <textarea name="nombre" placeholder="Nombre" rows="1" cols="15">{{ $grupo->nombre }}</textarea>
        
        <label for="biografia">Biografía</label>
        <textarea name="biografia" rows="5" cols="30">{{ $grupo->biografia }}</textarea>
        
        <label for="foto">Foto</label>
        <input type="file" name="foto" value={{ $grupo -> foto }}>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection