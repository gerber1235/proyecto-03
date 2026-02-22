<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Administrador</title>
@vite(['resources/css/app.css'])
</head>
<body>

<header>
    <div class="logo">EPICOS JUEGOS</div>
</header>

<div class="todo">

    <h1>Panel de administrador</h1>

    <div class="botones">
        <a href="{{ route('admin.juegos') }}" class="card">Total de juegos 150+</a>
        <a href="{{ route('admin.gratis') }}" class="card">Juegos Gratis</a>
        <a href="{{ route('admin.Des') }}" class="card">Juegos descuentos</a>
        <a href="{{ route('admin.usu') }}" class="card">Usuarios</a>
    </div>


    <div class="gestion">

        <div class="center">
            <h2>Usuarios</h2>
            <br>
            <h3>Usuarios</h3>
            <input type="text">
            <h3>ID</h3>
            <input type="text">
            <br><br>
            <button class="btn">Buscar Usuario</button>
        </div>

    </div>
</div>

</body>
</html>
