<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen de Pedido - Epicos Juegos</title>
@vite(['resources/css/app2.css'])
</head>
<body>

    <div class="checkout-container">
        <div class="header-item">
            <img src="{{ asset('assets/img/left-4-dead-3.webp') }}" alt="" class="game-thumb">
            <div class="title-section">
                <h1>Left 4 dead 3</h1>
                <div class="discount-badge">99%</div>
                <div class="prices-top">
                    <span style="text-decoration: line-through;">$1800*</span> &nbsp;&nbsp;
                    <span>$18.00</span>
                </div>
            </div>
        </div>

        <div class="row">
            <span>Precio</span>
            <span>$1800.00</span>
        </div>
        <div class="row">
            <span>Descuento por oferta</span>
            <span>$1782.00</span>
        </div>
        
        <div class="price-table">
            <div class="row total-row">
                <span>Total</span>
                <span>$18.00</span>
            </div>
        </div>

        <div class="legal-section">
            <div class="checkbox-custom"></div>
            <p>
                Haz clic aquí para aceptar compartir tu correo electrónico con migo. yo usare tu dirección de correo electrónico para acceder a tu historial y otros fines de acuerdo con su <a href="#">política de privacidad</a>, por lo que te recomendamos que la leas.
            </p>
        </div>

        <div class="disclaimer">
            Al seleccionar "Realizar pedido" a continuación, declaras que eres mayor de 18 años, confirmas que tienes autorización para usar este método de pago y aceptas el <a href="#">Acuerdo de licencia de usuario final</a>.
        </div>

        <button class="btn-order">Realizar pedido</button>
    </div>

</body>
</html>