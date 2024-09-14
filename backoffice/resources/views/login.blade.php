@include("estructura.header")
<head>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/styleLogin.css') }}" >
</head>

<div class="login-container">
    <h2>Login</h2>

    <form action="/login" method="post" class="login-form">
        @csrf
        <div class="form-group">
            <label for="email">Usuario</label>
            <input type="text" name="email" id="email" placeholder="Ingresa tu usuario">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" placeholder="Ingresa tu contraseña">
        </div>
        <div class="form-group">
            <input type="submit" value="Login" class="submit-btn">
        </div>
    </form>

    @if(session('loginInvalido') == true)
        <p class="error-msg">Credenciales inválidas</p>
    @endif
</div>
