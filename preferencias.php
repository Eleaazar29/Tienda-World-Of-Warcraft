<?php
session_start();

// Compruebo si el formulario se ha enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $idioma = $_POST["idioma"] ?? "es";
    $tema = $_POST["tema"] ?? "claro";

    // Creo y guardo las cookies por 30 días
    setcookie("idioma", $idioma, time() + (30 * 24 * 60 * 60), "/");
    setcookie("tema", $tema, time() + (30 * 24 * 60 * 60), "/");

    header("Location: index.php");
    exit;
}

// Cargo los valores guardados (o por defecto)
$idioma = $_COOKIE['idioma'] ?? 'es';
$tema = $_COOKIE['tema'] ?? 'claro';
?>

<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <title>Preferencias</title>
    <link rel="stylesheet" href="style.css?v=7">
</head>

<body class="<?php echo $tema; ?>">

<!-- BARRA NAVEGACIÓN -->
<nav>
    <div id="menu">
        <a href="index.php">
            <img src="img/Logo.png" alt="Logo" id="logo">
        </a>
    </div>

    <div id="opciones"> <!-- OPCIONES NAV -->
        <ul>
            <li><a href="index.php"><?php echo $idioma === 'es' ? 'Inicio' : 'Home'; ?></a></li>
            <li><a href="favoritos.php"><?php echo $idioma === 'es' ? 'Favoritos' : 'Favorites'; ?></a></li>
            <li><a href="tusCompras.php"><?php echo $idioma === 'es' ? 'Tus Compras' : 'Your Purchases'; ?></a></li>
            <li><a href="preferencias.php"><?php echo $idioma === 'es' ? 'Preferencias' : 'Preferences'; ?></a></li>
        </ul>
    </div>
</nav>

<div class="contenido-pagina">

    <!-- TÍTULO -->
    <div class="preferencias-titulo">
        <h2><?php echo ($idioma === 'es') ? "Preferencias del usuario" : "User Preferences"; ?></h2>
    </div>

    <!-- TARJETA DE OPCIONES -->
    <div class="preferencias-card">
        <form method="POST">

            <label><strong><?php echo $idioma === 'es' ? 'Idioma:' : 'Language:'; ?></strong></label>
            <select name="idioma">
                <option value="es" <?php if($idioma==='es') echo 'selected'; ?>>Español</option>
                <option value="en" <?php if($idioma==='en') echo 'selected'; ?>>English</option>
            </select>

            <label><strong><?php echo $idioma === 'es' ? 'Tema:' : 'Theme:'; ?></strong></label>
            <select name="tema">
                <option value="claro" <?php if($tema==='claro') echo 'selected'; ?>>
                    <?php echo $idioma==='es'?'Claro':'Light'; ?>
                </option>
                <option value="oscuro" <?php if($tema==='oscuro') echo 'selected'; ?>>
                    <?php echo $idioma==='es'?'Oscuro':'Dark'; ?>
                </option>
            </select>

            <button class="btn-preferencias" type="submit">
                <?php echo $idioma === 'es' ? 'Guardar preferencias' : 'Save preferences'; ?>
            </button>
        </form>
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

        <div class="footer-links">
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

</body>
</html>
