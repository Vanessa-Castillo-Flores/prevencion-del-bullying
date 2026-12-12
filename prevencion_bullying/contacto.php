<?php
require_once "db.php";

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $texto = trim($_POST["mensaje"] ?? "");
    if ($nombre !== "" && $texto !== "") {
        $stmt = $pdo->prepare("INSERT INTO mensajes (nombre, mensaje) VALUES (?, ?)");
        if ($stmt->execute([$nombre, $texto])) {
            $mensaje = "Gracias, tu mensaje fue enviado. No estás sol@.";
        } else {
            $mensaje = "Hubo un error al guardar.";
        }
    } else {
        $mensaje = "Por favor completa todos los campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensaje general - Rompe el silencio</title>
    <link rel="stylesheet" href="css/contacto.css">
</head>
<body>
    <nav>
        <img src="logo.jpeg" alt="Logo" class="logo-nav">
        <a href="index.php">Inicio</a>
        <a href="contacto.php" class="activo">Mensaje general</a>
        <a href="consejeria.php">Consejería</a>
        <a href="numeros_emergencia.php">Emergencia</a>
        <a href="login.php">Formulario</a>
    </nav>
    <header>
        <div class="logo-principal-contenedor"><img src="logo.jpeg" alt="Logo" class="logo-principal"></div>
        <h1>Mensaje General</h1>
        <p>Deja un mensaje de convivencia, apoyo o reflexión. Todo es confidencial.</p>
    </header>
    <main><section>
        <h2>Dejar un mensaje</h2>
        <?php if ($mensaje !== ""): ?><div class="alerta-exito"><?= htmlspecialchars($mensaje) ?></div><?php endif; ?>
        <form method="POST" action="contacto.php">
            <label for="nombre">Tu nombre o apodo:</label>
            <input type="text" id="nombre" name="nombre" maxlength="50" placeholder="Ej. Dunia o Anonimo" required>
            <label for="mensaje">Tu mensaje:</label>
            <textarea id="mensaje" name="mensaje" maxlength="500" placeholder="Escribe tu mensaje de convivencia..." required></textarea>
            <div class="contenedor-botones">
                <button type="submit" class="btn-creativo">💬 Enviar mensaje</button>
                <a href="index.php" class="btn-creativo btn-secundario">← Volver al inicio</a>
            </div>
        </form>
    </section></main>
    <button id="btnSubir" title="Subir">↑</button>
    <footer><p>Proyecto prevención del bullying - Espacio seguro y confidencial.</p></footer>
    <script src="scripts.js"></script>
</body>
</html>