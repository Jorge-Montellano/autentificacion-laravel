<h1>Login</h1>

@if(session('error'))
    <div style="color:white; background:red; padding:10px; margin-bottom:10px;">
        {{ session('error') }}
    </div>
@endif
<form action="/login" method="POST">
    @csrf

    Usuario:
    <input type="text" name="usuario">

    <br><br>

    Contraseña:
    <input type="password" name="password">

    <br><br>

    <button type="submit">
        Ingresar
    </button>
</form>

