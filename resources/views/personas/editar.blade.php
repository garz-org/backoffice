@extends('menu')

@section('content')

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/forms.css') }}" >

    <title>Editar persona</title>
</head>
<body>
    <span>Editar Persona</span>
<br><br>
    <form class="input-form" action="/personas/modificar" method="post">
        @csrf
        <input type="hidden" name="id" value={{ $persona -> id }}>
        <input type="hidden" name="user_id" value={{ $persona -> user_id }}>

        <label for="nombre">Nombre</label>
        <textarea name="nombre" rows="1" cols="15">{{ $persona->nombre }}</textarea>

        <label for="apellido">Apellido</label>
        <textarea name="apellido" rows="1" cols="15">{{ $persona->apellido }}</textarea>
        
        <label for="biografia">Biografía</label>
        <textarea name="biografia" rows="5" cols="30">{{ $persona->biografia }}</textarea>
        
        <label for="foto">Foto</label>
        <input type="file" name="foto" value={{ $persona -> foto }}>
        
        <label for="publico">Público</label>
        <input type="text" name="publico" value={{ $persona -> publico }}>
        
        <input type="submit" value="Modificar">
    </form>

    
</body>
</html>

@endsection