<?php
// Inicio la sesión
session_start();

// Cargo el idioma y el tema dependiendo de preferencias
$idioma = $_COOKIE['idioma'] ?? 'es';
$tema = $_COOKIE['tema'] ?? 'claro';

// TRADUCCIONES
$T = [
    "es" => [
        "inicio" => "Inicio",
        "tusCompras" => "Tus Compras",
        "preferencias" => "Preferencias",
        "log-in" => "Iniciar Sesión",
        "logout" => "Cerrar sesión",
        "bienvenido" => "¡Bienvenido,",
        "buscar" => "Buscar producto ...",
        "add_carrito" => "Añadir al carrito",
        "sub_1" => "1 Mes Suscripción",
        "sub_6" => "6 Meses Suscripción",
        "sub_12" => "12 Meses Suscripción",
        "geo_ok" => "Estás en:",
        "geo_fail" => "Ubicación no disponible",
        "favoritos" => "Favoritos",
    ],
    "en" => [
        "inicio" => "Home",
        "tusCompras" => "Your Purchases",
        "preferencias" => "Preferences",
        "log-in" => "Log in",
        "logout" => "Log out",
        "bienvenido" => "Welcome,",
        "buscar" => "Search product ...",
        "add_carrito" => "Add to cart",
        "sub_1" => "1 Month Subscription",
        "sub_6" => "6 Months Subscription",
        "sub_12" => "12 Months Subscription",
        "geo_ok" => "Located at:",
        "geo_fail" => "Location unavailable",
        "favoritos" => "Favorites",
    ]
];
?>

<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <title>Tienda Online WoW</title>
    <link rel="stylesheet" href="style.css?v=9">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>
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
            <li><a href="index.php"><?php echo $idioma === 'es' ? 'Inicio' : 'Home'; ?></a></li>
            <li><a href="favoritos.php"><?php echo $idioma === 'es' ? 'Favoritos' : 'Favorites'; ?></a></li>
            <li><a href="tusCompras.php"><?php echo $idioma === 'es' ? 'Tus Compras' : 'Your Purchases'; ?></a></li>
            <li><a href="preferencias.php"><?php echo $idioma === 'es' ? 'Preferencias' : 'Preferences'; ?></a></li>
        </ul>
    </div>

    <div class="nav-buttons"> <!-- BOTONES DEL NAV -->
        <!-- Muestro un botón de "Log out" si el usuario ha iniciado sesión -->
        <?php if (isset($_SESSION['usuario'])): ?>
            <a class="boton-logout" href="logout.php">
                <?php echo $T[$idioma]["logout"]; ?>
            </a>

        <!-- Muestro un botón de "Log in" si el usuario NO ha iniciado sesión -->
        <?php else: ?>
            <a class="boton-registro" href="login.php">
                <?php echo $T[$idioma]["log-in"]; ?>
            </a>
        <?php endif; ?>
    </div>
</nav>

<!-- CARRUSEL -->
<div class="contenedor-carrusel">
    <div class="swiper mySwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide"><img src="img/WoW_Classic_logo.jpg" alt="Banner 1"></div>
            <div class="swiper-slide"><img src="img/WoW_Tbc_logo.jpg" alt="Banner 2"></div>
            <div class="swiper-slide"><img src="img/WoW_LK_logo.jpg" alt="Banner 3"></div>
            <div class="swiper-slide"><img src="img/WoW_Cata_logo.png" alt="Banner 4"></div>
            <div class="swiper-slide"><img src="img/WoW_Pandaria_logo.jpg" alt="Banner 5"></div>
            <div class="swiper-slide"><img src="img/WoW_Draenor_logo.webp" alt="Banner 6"></div>
            <div class="swiper-slide"><img src="img/WoW_Legion_logo.jpg" alt="Banner 7"></div>
            <div class="swiper-slide"><img src="img/WoW_Bfa_logo.png" alt="Banner 8"></div>
            <div class="swiper-slide"><img src="img/WoW_ShadowLands_logo.png" alt="Banner 9"></div>
            <div class="swiper-slide"><img src="img/WoW_DF_logo.jpg" alt="Banner 10"></div>
            <div class="swiper-slide"><img src="img/WoW_WW_logo.avif" alt="Banner 11"></div>
            <div class="swiper-slide"><img src="img/WoW_MN_logo.webp" alt="Banner 12"></div>
            <div class="swiper-slide"><img src="img/WoW_TLT_logo.png" alt="Banner 13"></div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</div>

<!-- Muestro un mensaje de Bienvenida dependiendo del usuario -->
<?php if (isset($_SESSION['usuario'])): ?>
    <div class="bienvenida">
        <?php echo $T[$idioma]["bienvenido"]; ?> <strong><?php echo $_SESSION['usuario']; ?></strong>!
    </div>
<?php endif; ?>

<!-- BUSCADOR -->
<div class="buscador">
    <input type="text" id="buscar"placeholder="<?php echo $T[$idioma]["buscar"]; ?>"onkeyup="filtrarProductos()">
</div>

<!-- PRODUCTOS -->
<div class="product-grid">

    <div class="product-card">
        <img src="img/World of Warcraft.png" alt="">
        <h3>World of Warcraft</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">14.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="1" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="1"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft The Burning Crusade.png" alt="">
        <h3>World of Warcraft The Burning Crusade</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">19.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="2" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="2"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft Wrath of the Lich King.jpg" alt="">
        <h3>World of Warcraft Wrath of the Lich King</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">29.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="3" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="3"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft Cataclysm.jpg" alt="">
        <h3>World of Warcraft Cataclysm</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">39.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="4" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="4"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft Mists of Pandaria.jpg" alt="">
        <h3>World of Warcraft Mists of Pandaria</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">49.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="5" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="5"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft Warlords of Draenor.jpg" alt="">
        <h3>World of Warcraft Warlords of Draenor</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">59.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="6" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="6"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft Legion.jpg" alt="">
        <h3>World of Warcraft Legion</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">69.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="7" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="7"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft Battle for Azeroth.jpg" alt="">
        <h3>World of Warcraft Battle for Azeroth</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">64.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="8" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="8"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft Shadowlands.jpg" alt="">
        <h3>World of Warcraft Shadowlands</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">69.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="9" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="9"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft DragonFlight.png" alt="">
        <h3>World of Warcraft DragonFlight</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">74.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="10" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="10"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft The War Within.jpeg" alt="">
        <h3>World of Warcraft The War Within</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">79.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="11" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="11"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft Midnight.png" alt="">
        <h3>World of Warcraft Midnight</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">84.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="12" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="12"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/World of Warcraft The Last Titan.png" alt="">
        <h3>World of Warcraft The Last Titan</h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">99.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="13" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="13"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/Suscripcion 1 mes.png" alt="">
        <h3><?php echo $T[$idioma]["sub_1"]; ?></h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">12.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="100" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="100"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/Suscripcion 6 mes.png" alt="">
        <h3><?php echo $T[$idioma]["sub_6"]; ?></h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">64.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="101" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="101"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>

    <div class="product-card">
        <img src="img/Suscripcion 12 mes.png" alt="">
        <h3><?php echo $T[$idioma]["sub_12"]; ?></h3>
        <div class="valoracion-stars" id="val-1">Cargando estrellas...</div>
        <p class="precio">129.99 €</p>
        <div class="boton-producto">
            <button class="btn-favorito" data-id="102" onclick="toggleFavorito(this)">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
            <button class="btn-comprar" data-id="102"> <!-- Añado un identificador para que lo gestione el JS -->
                <?php echo $T[$idioma]["add_carrito"]; ?> 
                <svg class="icono-carrito" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M0 1h4.764l3 11h10.515l3.088-9.265l1.898.633L19.72 14H7.78l-.5 2H22v2H4.72l1.246-4.989L3.236 3H0V1Zm14 1v3h3v2h-3v3h-2V7H9V5h3V2h2ZM4 21a2 2 0 1 1 4 0a2 2 0 0 1-4 0Zm14 0a2 2 0 1 1 4 0a2 2 0 0 1-4 0Z"/>
                </svg>
            </button>
        </div>
    </div>
</div>

<!-- GEOLOCALIZACIÓN -->
<div id="contenedor-mapa">
    <h2>Donde nos encontramos</h2>
    <div id="mapa"></div>
</div>

<div class="cart-floating-btn" onclick="toggleCart()">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
    <span id="cart-count">0</span>
</div>

<div id="cart-overlay" class="cart-overlay" onclick="toggleCart()"></div>

<div id="cart-sidebar" class="cart-sidebar">
    <div class="cart-header">
        <h3>Tu carrito</h3>
        <button class="close-cart" onclick="toggleCart()">×</button>
    </div>

    <div id="cart-items" class="cart-items">
        <p class="empty-msg">El carrito está vacío</p>
    </div>

    <div class="cart-footer">
        <div class="cart-total">
            <span>Total:</span>
            <span id="cart-sidebar-total">0.00 €</span>
        </div>
        <button class="btn-vaciar" onclick="vaciarCarritoLateral()">Vaciar carrito</button>
        <a href="tusCompras.php" class="btn-checkout">Ver Pedido Completo</a>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">

    <div class="footer-contenido">
        <div class="footer-logo">
            <a href="index.php">
                <img src="img/Logo.png" alt="">
            </a>
        </div>

        <div class="footer-links"> <!-- OPCIONES DEL FOOTER -->
            <a href="index.php"><?php echo $idioma === 'es' ? 'Inicio' : 'Home'; ?></a>
            <p>|</p>
            <a href="favoritos.php"><?php echo $idioma === 'es' ? 'Favoritos' : 'Favorites'; ?></a>
            <p>|</p>
            <a href="tusCompras.php"><?php echo $idioma === 'es' ? 'Tus Compras' : 'Your Purchases'; ?></a>
            <p>|</p>
            <a href="preferencias.php"><?php echo $idioma === 'es' ? 'Preferencias' : 'Preferences'; ?></a>
        </div>
    </div>

    <div class="footer-copy">
        <p>© 2025 - Tienda Online WoW | Proyecto Web - Eleazar</p>
    </div>
</footer>

<script src="js/productos.js?v=4"></script>
<script src="js/carrito.js?v=999"></script>
<script src="js/preferencias.js?v=4"></script>
<script src="js/nuevasFuncionalidades.js?v=200"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>

</body>
</html>
