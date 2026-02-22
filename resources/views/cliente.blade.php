<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Epicos Juegos</title>
@vite(['resources/css/app1.css'])
</head>
<body>

    <header>
        <div class="logo-section">
            <img src="" alt="Logo" width="40">
            <h2>Epicos Juegos</h2>
        </div>
        <nav>
            <span>👤 Inicio</span>
            <span>🛒 Juegos</span>
            <a href="{{ route('compra') }}" class="btn-comprar">comprar</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-text">
            <h1>Video juegos y mas.</h1>
            <p>Todos los juegos que juegas a un precio increíble, aprovecha estos descuentos y vive la experiencia del mundo gamer.</p>
        </div>
        <div class="hero-image-container">
            <img src="{{ asset('assets/img/videojuegos.jpg') }}" alt="">
        </div>
    </section>

    <h2 style="padding-left: 50px; margin-top: 30px;">Mejores Ofertas</h2>
    
    <div class="ofertas-container">
        <div class="offers-grid">
            <div class="game-card">
                <img src="{{ asset('assets/img/left-4-dead-3.webp') }}" alt="">
                <p><strong>Left 4 dead 3</strong></p>
                <div class="price-tag">
                    <span class="discount">99%</span>
                    <span style="text-decoration: line-through;">$1800</span>
                    <span>$18.00</span>
                </div>
            </div>
            <div class="game-card">
                <img src="{{ asset('assets/img/half-life-3.webp') }}" alt="">
                <p><strong>Half-Life 3</strong></p>
                <div class="price-tag">
                    <span class="discount">95%</span>
                    <span style="text-decoration: line-through;">$1600</span>
                    <span>$80.00</span>
                </div>
            </div>
            <div class="game-card">
                <img src="{{ asset('assets/img/portal_3.jpg') }}" alt="">
                <p><strong>Portal 3</strong></p>
                <div class="price-tag">
                    <span class="discount">90%</span>
                    <span style="text-decoration: line-through;">$1300</span>
                    <span>$130.00</span>
                </div>
            </div>
        </div>

        <div class="free-games-box">
            <div style="display: flex; align-items: center; justify-content: space-between;">
                <h3>Juegos Gratis</h3>
                <span>🎁</span>
            </div>
            <div class="free-grid">
                <div class="free-item">
                    <img src="{{ asset('assets/img/gta-6.webp') }}" alt="">
                    <span class="label-gratis">Gratis Ahora</span>
                    <p>Hasta el 12 de Febrero</p>
                </div>
                <div class="free-item">
                    <img src="{{ asset('assets/img/1366_2000.jpg') }}" alt="">
                    <span class="label-prox">Próximamente</span>
                    <p>Después del 12 hasta el 19 de febrero</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>