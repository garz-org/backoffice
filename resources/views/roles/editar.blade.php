@extends('menu')

@section('content')

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/forms.css') }}">
    <title>Document</title>
</head>

<body>
    <span>Editar Rol</span>
    <br><br>
    <form class="input-form" action="/roles/modificar" method="post">
        @csrf
        <input type="hidden" name="id" value={{ $rol->id }}>

        <label for="rol">Rol</label>
        <textarea name="rol" placeholder="Rol" rows="1" cols="20">{{ $rol->rol }}</textarea>

        <input type="submit" value="Modificar">
        </form>


</body>

</html>

@endsection