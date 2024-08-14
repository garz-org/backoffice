<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Backoffice</title>
</head>
<body>
    <p>
        @if(Auth::check())
            Bienvenido {{ Auth::user() -> name }}. 
            <a href="/logout">Cerrar sesión</a> <br>
        @endif
    </p>