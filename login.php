<?php
session_start();

// Cargar idioma y tema desde las cookies
$idioma = $_COOKIE['idioma'] ?? 'es';
$tema = $_COOKIE['tema'] ?? 'claro';

// TRADUCCIONES
$T = [
    "es" => [
        "titulo" => "Iniciar Sesión",
        "usuario" => "Usuario",
        "password" => "Contraseña",
        "entrar" => "Entrar",
        "volver" => "← Volver a la tienda",
        "err_campos" => "Debes completar todos los campos",
        "err_password" => "La contraseña debe tener entre 4 y 30 caracteres",
        "err_login" => "Usuario o contraseña incorrectos",
        "test_users" => "Usuarios de prueba",
        "admin" => "Administrador",
        "user" => "Usuario normal",
        "usuario_txt" => "Usuario",
        "password_txt" => "Contraseña",
    ],
    "en" => [
        "titulo" => "Log in",
        "usuario" => "Username",
        "password" => "Password",
        "entrar" => "Sign in",
        "volver" => "← Back to store",
        "err_campos" => "You must complete all fields",
        "err_password" => "Password must be between 4 and 30 characters",
        "err_login" => "Incorrect username or password",
        "test_users" => "Test users",
        "admin" => "Administrator",
        "user" => "Regular user",
        "usuario_txt" => "User",
        "password_txt" => "Password",
    ]
];

// Array de errores vacío
$errores = [];

// Compruebo si el formulario se ha envidado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Limpieza de datos
    $usuario = trim($_POST["usuario"] ?? "");
    $password = trim($_POST["password"] ?? "");

    // Compruebo si alguno de los campos esta vacío
    if ($usuario === '' || $password === '') {
        $errores[] = $T[$idioma]["err_campos"];
    }

    // Compruebo la longitud de la contraseña
    if (strlen($password) < 4 || strlen($password) > 30) {
        $errores[] = $T[$idioma]["err_password"];
    }

    // Inicio sesión si no hay errores previos 
    if (empty($errores)) {

        // Comparo si el usuario es "admin" y la contraseña "admin123"
        if ($usuario === 'admin' && $password === 'admin123') {

            // Guardo el nombre para asignarlo en el index
            $_SESSION['usuario'] = $usuario;

            // Le asigno el rol de "Administrador
            $_SESSION['rol'] = 'Administrador';
            header('Location: index.php');
            exit;

        // Comparo si el usuario es "user" y la contraseña "user123"
        } elseif ($usuario === 'user' && $password === 'user123') {

            // Guardo el nombre para asignarlo en el index
            $_SESSION['usuario'] = $usuario;

            // Le asigno el rol de "Usuario"
            $_SESSION['rol'] = 'Usuario';
            header('Location: index.php');
            exit;

        } else {
            // Si no coincide con los dos usuarios posibles sale un error
            $errores[] = $T[$idioma]["err_login"];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?php echo $idioma; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $T[$idioma]["titulo"]; ?></title>
    <link rel="stylesheet" href="style.css?v=7">
</head>

<body class="login-body">

    <!-- CONTENEDOR INICIO SESIÓN -->
    <div class="login-container">

        <img src="img/Logo.png" class="login-logo" alt="Logo">

        <h2><?php echo $T[$idioma]["titulo"]; ?></h2>

        <!-- Muestro los errores si el usuario se equivoca -->
        <?php if (!empty($errores)): ?>
            <div class="error">
                <?php echo $errores[0]; ?>
            </div>
        <?php endif; ?>

        <!-- Creo un formulario para recibir los datos del usuario -->
        <form method="post">

            <input type="text" name="usuario" placeholder="<?php echo $T[$idioma]["usuario"]; ?>">

            <input type="password" name="password" placeholder="<?php echo $T[$idioma]["password"]; ?>">

            <button type="submit"><?php echo $T[$idioma]["entrar"]; ?></button>

            <a href="index.php" class="volver"><?php echo $T[$idioma]["volver"]; ?></a>

        </form>

        <!-- Muestro un mensaje para ver los usuarios que existen -->
        <div class="chuleta">
            <h3><?php echo $T[$idioma]["test_users"]; ?></h3>
            <p>
                <strong><?php echo $T[$idioma]["admin"]; ?>:</strong>
                <?php echo $T[$idioma]["usuario_txt"]; ?>: admin |
                <?php echo $T[$idioma]["password_txt"]; ?>: admin123
            </p>

            <p>
                <strong><?php echo $T[$idioma]["user"]; ?>:</strong>
                <?php echo $T[$idioma]["usuario_txt"]; ?>: user |
                <?php echo $T[$idioma]["password_txt"]; ?>: user123
            </p>
        </div>
    </div>

</body>
</html>
