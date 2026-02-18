<?php
session_start();
$idioma = $_COOKIE['idioma'] ?? 'es';
$tema = $_COOKIE['tema'] ?? 'claro';
?>
<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <title>Favoritos - WoW</title>
    <link rel="stylesheet" href="style.css?v=20">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script>const usuarioLogueado = <?php echo isset($_SESSION['usuario']) ? 'true' : 'false'; ?>;</script>
</head>
<body class="<?php echo $tema; ?>">

<!-- BARRA NAVEGACIÓN -->
<nav>
    <div id="menu">
        <a href="index.php"><img src="img/Logo.png" alt="Logo" id="logo"></a>
    </div>
    <div id="opciones">
        <ul>
            <li><a href="index.php">Inicio</a></li>
            <li><a href="favoritos.php">Favoritos</a></li>
            <li><a href="tusCompras.php">Tus Compras</a></li>
            <li><a href="preferencias.php">Preferencias</a></li>
        </ul>
    </div>
    <div class="nav-buttons">
        <?php if (isset($_SESSION['usuario'])): ?>
            <a class="boton-logout" href="logout.php">Logout</a>
        <?php else: ?>
            <a class="boton-registro" href="login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>

<!-- CONTENIDO DE LA PÁGINA -->
<div class="contenido-pagina">
    <div class="preferencias-titulo" style="margin-top: 30px;">
        <h2>Tus Favoritos</h2>
    </div>

    <div id="lista-favoritos" class="product-grid" style="min-height: 300px;">
        <p>Cargando favoritos...</p>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-contenido">
        <div class="footer-logo"><img src="img/Logo.png" alt=""></div>
        <div class="footer-links">
            <a href="index.php">Inicio</a> | 
            <a href="favoritos.php">Favoritos</a> | 
            <a href="tusCompras.php">Tus Compras</a> | 
            <a href="preferencias.php">Preferencias</a>
        </div>
    </div>
    <div class="footer-copy"><p>© 2025 - Tienda Online WoW</p></div>
</footer>

<!-- CARRITO LATERAL -->
<div id="cart-sidebar" class="cart-sidebar">
    <div class="cart-header"><h3>Tu carrito</h3><button class="close-cart" onclick="toggleCart()">×</button></div>
    <div id="cart-items" class="cart-items"></div>
    <div class="cart-footer">
        <div class="cart-total"><span>Total:</span><span id="cart-sidebar-total">0.00 €</span></div>
        <button class="btn-vaciar" onclick="vaciarCarritoLateral()">Vaciar</button>
        <a href="tusCompras.php" class="btn-checkout">Ver Pedido</a>
    </div>
</div>
<div id="cart-overlay" class="cart-overlay" onclick="toggleCart()"></div>
<div class="cart-floating-btn" onclick="toggleCart()">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
    <span id="cart-count">0</span>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="js/productos.js"></script>
<script src="js/carrito.js?v=999"></script>
<script src="js/nuevasFuncionalidades.js?v=999"></script>

</body>
</html>