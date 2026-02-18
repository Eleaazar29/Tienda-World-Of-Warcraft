<?php
session_start();

// Cargar idioma y tema desde cookies
$idioma = $_COOKIE['idioma'] ?? 'es';
$tema   = $_COOKIE['tema'] ?? 'claro';

// TRADUCCIONES
$T = [
    "es" => [
        "inicio" => "Inicio",
        "tusCompras" => "Tus Compras",
        "preferencias" => "Preferencias",
        "carrito_titulo" => "Resumen de tu Pedido",
        "total" => "Total a pagar",
        "finalizar" => "Finalizar compra",
        "logout" => "Cerrar sesión",
        "registrarse" => "Registrarse",
        "favoritos" => "Favoritos"
    ],
    "en" => [
        "inicio" => "Home",
        "tusCompras" => "Your Purchases",
        "preferencias" => "Preferences",
        "carrito_titulo" => "Order Summary",
        "total" => "Total to pay",
        "finalizar" => "Finish purchase",
        "logout" => "Log out",
        "registrarse" => "Sign up",
        "favoritos" => "Favorites"
    ]
];
?>

<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo $T[$idioma]["tusCompras"]; ?></title>
    <link rel="stylesheet" href="style.css?v=7">
    <script>const usuarioLogueado = <?php echo isset($_SESSION['usuario']) ? 'true' : 'false'; ?>;</script>
</head>

<body class="<?php echo $tema; ?>">

<!-- BARRA NAVEGACIÓN -->
<nav>
    <div id="menu">
        <a href="index.php">
            <img src="img/Logo.png" alt="Logo" id="logo">
        </a>
    </div>

    <div id="opciones"> <!-- OPCIONES DEL NAV -->
        <ul>
            <li><a href="index.php"><?php echo $T[$idioma]["inicio"]; ?></a></li>
            <li><a href="favoritos.php"><?php echo $T[$idioma]["favoritos"]; ?></a></li>
            <li><a href="tusCompras.php"><?php echo $T[$idioma]["tusCompras"]; ?></a></li>
            <li><a href="preferencias.php"><?php echo $T[$idioma]["preferencias"]; ?></a></li>
        </ul>
    </div>

    <div class="nav-buttons"> <!-- BOTONES DEL NAV -->
        <!-- Muestro un botón de "Log out" si el usuario ha iniciado sesión -->
        <?php if (isset($_SESSION["usuario"])): ?>
            <a class="boton-logout" href="logout.php">
                <?php echo $T[$idioma]["logout"]; ?>
            </a>

        <!-- Muestro un botón de "Log in" si el usuario NO ha iniciado sesión -->
        <?php else: ?>
            <a class="boton-registro" href="login.php">
                <?php echo $T[$idioma]["registrarse"]; ?>
            </a>
        <?php endif; ?>
    </div>
</nav>

<!-- Muestro un titulo para el resumen del pedido -->
<div class="bienvenida">
    <h2><?php echo $T[$idioma]["carrito_titulo"]; ?></h2>
</div>

<!-- PRODUCTOS DEL PEDIDO -->
<div class="contenedor-principal">

    <p class="fecha-compra">Fecha: <span id="fecha-hoy"></span></p>

    <div id="carrito" class="product-grid"></div>

    <hr class="separador">

    <div class="resumen-compra">
        <h3>
            <?php echo $T[$idioma]["total"]; ?>: 
            <span id="total" class="precio-destacado">0.00 €</span>
        </h3>

        <button onclick="finalizarCompra()" class="btn-comprar btn-finalizar">
            <?php echo $T[$idioma]["finalizar"]; ?>
        </button>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="footer-contenido">
        <div class="footer-logo">
            <a href="index.php"><img src="img/Logo.png" alt=""></a>
        </div>
        <div class="footer-links">
            <a href="index.php"><?php echo $T[$idioma]["inicio"]; ?></a>
            <p>|</p>
            <a href="favoritos.php"><?php echo $idioma === 'es' ? 'Favoritos' : 'Favorites'; ?></a>
            <p>|</p>
            <a href="tusCompras.php"><?php echo $T[$idioma]["tusCompras"]; ?></a>
            <p>|</p>
            <a href="preferencias.php"><?php echo $T[$idioma]["preferencias"]; ?></a>
        </div>
    </div>
    <div class="footer-copy">
        <p>© 2025 - Tienda Online WoW | Proyecto Web</p>
    </div>
</footer>

<script src="js/productos.js"></script>
<script src="js/carrito.js"></script>
<!-- Muestro la fecha actual para saber el dia de la compra -->
<script>
    document.getElementById("fecha-hoy").textContent = new Date().toLocaleDateString();
</script>

</body>
</html>
