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

        <div class="left">
            <h2>Gestion de descuentos</h2>
            <button class="btn">Editar %</button>

            <table>
                <thead>
                    <tr>
                        <th>Titulo</th>
                        <th>Edicion</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Minecraft</td>
                        <td><button class="bte">Editar</button></td>
                    </tr>
                    <tr>
                        <td>Garry’s Mod</td>
                        <td><button class="bte">Editar</button></td>
                    </tr>
                    <tr>
                        <td>Euro Truck Simulator 2</td>
                        <td><button class="bte">Editar</button></td>
                    </tr>
                    <tr>
                        <td>Diablo III</td>
                        <td><button class="bte">Editar</button></td>
                    </tr>
                    <tr>
                        <td>The Witcher 3: Wild Hunt</td>
                        <td><button class="bte">Editar</button></td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>
