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
    <img src="{{ asset('assets/img/EVND.jpg') }}" alt="">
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
            <h2>Gestión de juegos</h2>
            <button class="btn">+ Agregar Nuevo Juego</button>

            <table>
                <thead>
                    <tr>
                        <th>Titulo</th>
                        <th>Activos</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Minecraft</td>
                        <td><span class="A"></span></td>
                    </tr>
                    <tr>
                        <td>Terraria</td>
                        <td><span class="I"></span></td>
                    </tr>
                    <tr>
                        <td>Stardew Valley</td>
                        <td><span class="I"></span></td>
                    </tr>
                    <tr>
                        <td>Garry’s Mod</td>
                        <td><span class="A"></span></td>
                    </tr>
                    <tr>
                        <td>Euro Truck Simulator 2</td>
                        <td><span class="A"></span></td>
                    </tr>
                    <tr>
                        <td>Diablo III</td>
                        <td><span class="A"></span></td>
                    </tr>
                    <tr>
                        <td>The Witcher 3: Wild Hunt</td>
                        <td><span class="A"></span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="right">
            <h3>Mejores ventas</h3>
            <div class="chart">
                <div class="bar bar1"></div>
                <div class="bar bar2"></div>
                <div class="bar bar3"></div>
            </div>

            <div class="MV">
                <div class="MV1">Left 4 dead 3</div>
                <div class="MV2">Half life 3</div>
                <div class="MV3">Portal 3</div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
