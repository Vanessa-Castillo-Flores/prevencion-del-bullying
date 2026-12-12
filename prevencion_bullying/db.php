<?php
if ($_SERVER['HTTP_HOST'] == 'localhost' || $_SERVER['HTTP_HOST'] == '127.0.0.1') {
    $host = "localhost";
    $usuario = "root";
    $contrasena = "";
    $base_datos = "prevencion_bullying";
} else {
    $host = "sql308.infinityfree.com";
    $usuario = "if0_43417162";
    $contrasena = "Tu_CONTRASEÑA_AQUI";
    $base_datos = "if0_43417162_Proyecto";
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$base_datos;charset=utf8", $usuario, $contrasena);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("No fue posible conectar: " . $e->getMessage());
}
?>