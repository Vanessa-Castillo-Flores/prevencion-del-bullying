<?php
session_start();

if (isset($_SESSION['usuario_correo'])) {
    header("Location: formulario.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correoRaw = trim($_POST["correo"] ?? "");
    $correo = filter_var($correoRaw, FILTER_SANITIZE_EMAIL);

    if ($correo === "") {
        $error = "Por favor, escribe tu correo para continuar.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error = "Por favor, escribe un correo válido.";
    } else {
        $_SESSION['usuario_correo'] = $correo;
        header("Location: formulario.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Formulario - Rompe el silencio</title>
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <nav>
        <img src="logo.jpeg" alt="Logo" class="logo-nav">
        <a href="index.php">Inicio</a>
        <a href="contacto.php">Mensaje general</a>
        <a href="consejeria.php">Consejería</a>
        <a href="numeros_emergencia.php">Emergencia</a>
        <a href="login.php" class="activo">Formulario</a>
    </nav>
    <header>
        <div class="logo-principal-contenedor"><img src="logo.jpeg" alt="Logo" class="logo-principal"></div>
        <h1>Acceso al Formulario</h1>
        <p>Registra tu correo para responder la encuesta de forma segura y confidencial.</p>
    </header>
    <main><section>
        <h2>Registrar correo</h2>
        <p>Ingresa tu correo para continuar al formulario.</p>
        <?php if ($error !== ""): ?><div class="alerta-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <form method="POST" action="login.php" autocomplete="off">
            <label for="correo"><strong>Correo electrónico:</strong></label>
            <input type="text" id="correo" name="correo" placeholder="ejemplo@escuela.edu.mx" required>
            <div class="contenedor-botones">
                <button type="submit" class="btn-creativo">Entrar al formulario</button>
                <a href="index.php" class="btn-creativo btn-secundario">← Volver al inicio</a>
            </div>
        </form>
        <img src="imagen7.jpeg" alt="Pedir ayuda es de valientes" class="imagen-seccion">
    </section></main>
    <button id="btnSubir" title="Subir">↑</button>
    <footer><p>Proyecto prevención del bullying - Espacio seguro y confidencial.</p></footer>
    <script src="scripts.js"></script>
</body>
</html>