<?php
session_start();
if (!isset($_SESSION['usuario_correo'])) { header("Location: login.php"); exit; }
require_once "db.php";
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitizar correo de la sesión
    $correo = filter_var($_SESSION['usuario_correo'], FILTER_SANITIZE_EMAIL);
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "<p class='msg-error'>Correo inválido, vuelve a iniciar sesión.</p>";
    } else {
        // Sanitizar sexo: solo Masculino o Femenino
        $sexo = $_POST['sexo'] ?? "";
        $sexo = trim(strip_tags($sexo));
        if ($sexo !== "Masculino" && $sexo !== "Femenino") $sexo = "";

        $respuestas = [];
        $faltantes = [];
        if ($sexo === "") $faltantes[] = "Sexo";
        for ($i = 1; $i <= 25; $i++) {
            $key = "p".$i;
            $val = $_POST[$key] ?? "";
            // Sanitizar: solo puede ser "0" o "1", lo demás se descarta
            if ($val !== "0" && $val !== "1") {
                $faltantes[] = "Pregunta ".$i;
            } else {
                $respuestas[$key] = (int)$val;
            }
        }

        if (!empty($faltantes)) {
            $mensaje = "<p class='msg-error'>Te falta contestar: ".htmlspecialchars(implode(", ", $faltantes))."</p>";
        } else {
            try {
                $sql = "INSERT INTO formulario_bullying (correo, sexo, p1, p2, p3, p4, p5, p6, p7, p8, p9, p10, p11, p12, p13, p14, p15, p16, p17, p18, p19, p20, p21, p22, p23, p24, p25) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $vals = [$correo, $sexo];
                for ($i = 1; $i <= 25; $i++) $vals[] = $respuestas["p".$i];
                if ($stmt->execute($vals)) {
                    $mensaje = "<p class='msg-ok'>¡Tus respuestas se guardaron correctamente!</p>";
                } else {
                    $mensaje = "<p class='msg-error'>Error al guardar, intenta de nuevo.</p>";
                }
            } catch (Exception $e) {
                $mensaje = "<p class='msg-error'>Error al guardar: no se pudo conectar con la base de datos o falta la tabla formulario_bullying en InfinityFree.</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario - Rompe el silencio</title>
    <link rel="stylesheet" href="css/formulario.css">
</head>
<body>
    <nav>
        <img src="logo.jpeg" alt="Logo" class="logo-nav">
        <a href="index.php">Inicio</a>
        <a href="contacto.php">Mensaje general</a>
        <a href="consejeria.php">Consejería</a>
        <a href="numeros_emergencia.php">Emergencia</a>
        <a href="formulario.php" class="activo">Formulario</a>
    </nav>
    <header>
        <div class="logo-principal-contenedor"><img src="logo.jpeg" alt="Logo" class="logo-principal"></div>
        <h1>Formulario sobre Bullying</h1>
        <p>Responde las siguientes preguntas</p>
    </header>
    <main>
        <section>
            <h2>Responde las siguientes preguntas</h2>
            <p>Selecciona tu sexo y contesta con total sinceridad.</p>
            <?php echo $mensaje; ?>
            <p id="textoProgreso">Has contestado 0 de 26 preguntas</p>
            <div style="background:#eee;border-radius:10px;overflow:hidden;height:12px;margin:10px 0;"><div id="barraProgreso" style="width:0%;height:100%;background:#7b2fbf;"></div></div>
            <p id="mensaje-falta" style="color:#b8425a;font-weight:bold;"></p>
            <form action="" method="POST" id="formBullying">
                <strong>Sexo:</strong><br>
                <input type="radio" id="masculino" name="sexo" value="Masculino" required>
                <label for="masculino">Masculino</label><br>
                <input type="radio" id="femenino" name="sexo" value="Femenino">
                <label for="femenino">Femenino</label><br><br>
                <div class="pregunta"><p>1. ¿Alguna vez has visto que un compañero sea molestado repetidamente por otros?</p><input type="radio" name="p1" value="1" required><label>Sí</label><input type="radio" name="p1" value="0"><label>No</label></div>
                <div class="pregunta"><p>2. ¿Te has sentido inseguro en tu contexto social por el miedo a burlas?</p><input type="radio" name="p2" value="1" required><label>Sí</label><input type="radio" name="p2" value="0"><label>No</label></div>
                <div class="pregunta"><p>3. ¿Crees que el grupo de amigos con el que te juntas influye en que sufras o hagas bullying?</p><input type="radio" name="p3" value="1" required><label>Sí</label><input type="radio" name="p3" value="0"><label>No</label></div>
                <div class="pregunta"><p>4. ¿Alguna vez hiciste bullying o fuiste víctima de él por encajar en un grupo?</p><input type="radio" name="p4" value="1" required><label>Sí</label><input type="radio" name="p4" value="0"><label>No</label></div>
                <div class="pregunta"><p>5. ¿Consideras que en las fiestas o reuniones sociales se da más el bullying por presión social?</p><input type="radio" name="p5" value="1" required><label>Sí</label><input type="radio" name="p5" value="0"><label>No</label></div>
                <div class="pregunta"><p>6. ¿Te has sentido juzgado por tu apariencia?</p><input type="radio" name="p6" value="1" required><label>Sí</label><input type="radio" name="p6" value="0"><label>No</label></div>
                <div class="pregunta"><p>7. ¿Te has sentido juzgado por tu contexto económico?</p><input type="radio" name="p7" value="1" required><label>Sí</label><input type="radio" name="p7" value="0"><label>No</label></div>
                <div class="pregunta"><p>8. ¿Sientes que en tu contexto escolar se hace algo real contra el bullying?</p><input type="radio" name="p8" value="1" required><label>Sí</label><input type="radio" name="p8" value="0"><label>No</label></div>
                <div class="pregunta"><p>9. ¿Alguna vez has recibido un comentario negativo sobre tu forma de hablar?</p><input type="radio" name="p9" value="1" required><label>Sí</label><input type="radio" name="p9" value="0"><label>No</label></div>
                <div class="pregunta"><p>10. ¿Alguna vez alguien ha difundido un rumor sobre ti en la escuela?</p><input type="radio" name="p10" value="1" required><label>Sí</label><input type="radio" name="p10" value="0"><label>No</label></div>
                <div class="pregunta"><p>11. ¿Alguna vez has presenciado que alguien dañe o esconda las pertenencias de otro compañero?</p><input type="radio" name="p11" value="1" required><label>Sí</label><input type="radio" name="p11" value="0"><label>No</label></div>
                <div class="pregunta"><p>12. ¿Alguna vez has visto que un compañero sea amenazado por otros estudiantes?</p><input type="radio" name="p12" value="1" required><label>Sí</label><input type="radio" name="p12" value="0"><label>No</label></div>
                <div class="pregunta"><p>13. ¿Alguna vez has sentido que alguien intenta intimidarte dentro de la escuela?</p><input type="radio" name="p13" value="1" required><label>Sí</label><input type="radio" name="p13" value="0"><label>No</label></div>
                <div class="pregunta"><p>14. ¿Alguna vez has dejado de participar en una actividad escolar por miedo a las burlas?</p><input type="radio" name="p14" value="1" required><label>Sí</label><input type="radio" name="p14" value="0"><label>No</label></div>
                <div class="pregunta"><p>15. ¿Alguna vez has visto que se burlen de un compañero por sus calificaciones o desempeño escolar?</p><input type="radio" name="p15" value="1" required><label>Sí</label><input type="radio" name="p15" value="0"><label>No</label></div>
                <div class="pregunta"><p>16. ¿Alguna vez has observado que un compañero sea tratado de manera diferente por su forma de hablar o expresarse?</p><input type="radio" name="p16" value="1" required><label>Sí</label><input type="radio" name="p16" value="0"><label>No</label></div>
                <div class="pregunta"><p>17. ¿Alguna vez has intervenido para defender a alguien que estaba siendo tratado mal por otros compañeros?</p><input type="radio" name="p17" value="1" required><label>Sí</label><input type="radio" name="p17" value="0"><label>No</label></div>
                <div class="pregunta"><p>18. ¿Alguna vez has pedido ayuda a un compañero para resolver una situación de bullying?</p><input type="radio" name="p18" value="1" required><label>Sí</label><input type="radio" name="p18" value="0"><label>No</label></div>
                <div class="pregunta"><p>19. ¿Alguna vez han hecho comentarios sobre ti frente a tus compañeros para hacerte sentir mal?</p><input type="radio" name="p19" value="1" required><label>Sí</label><input type="radio" name="p19" value="0"><label>No</label></div>
                <div class="pregunta"><p>20. ¿Alguna vez has dejado de juntarte con alguien por miedo a que se burlaran de ti?</p><input type="radio" name="p20" value="1" required><label>Sí</label><input type="radio" name="p20" value="0"><label>No</label></div>
                <div class="pregunta"><p>21. ¿Alguna vez han utilizado un chat o grupo escolar para molestarte?</p><input type="radio" name="p21" value="1" required><label>Sí</label><input type="radio" name="p21" value="0"><label>No</label></div>
                <div class="pregunta"><p>22. ¿Alguna vez has sentido que tus compañeros te hacían a un lado intencionalmente como forma de juego?</p><input type="radio" name="p22" value="1" required><label>Sí</label><input type="radio" name="p22" value="0"><label>No</label></div>
                <div class="pregunta"><p>23. ¿Alguna vez has sentido que tus compañeros te hacían a un lado intencionalmente?</p><input type="radio" name="p23" value="1" required><label>Sí</label><input type="radio" name="p23" value="0"><label>No</label></div>
                <div class="pregunta"><p>24. ¿Alguna vez te han excluido o criticado por tu religión, tus creencias o tus valores?</p><input type="radio" name="p24" value="1" required><label>Sí</label><input type="radio" name="p24" value="0"><label>No</label></div>
                <div class="pregunta"><p>25. ¿Te han hecho menos por tu forma de vestir, tu estilo o por tus gustos musicales y hobbies?</p><input type="radio" name="p25" value="1" required><label>Sí</label><input type="radio" name="p25" value="0"><label>No</label></div>
                <input type="submit" value="Guardar respuestas">
            </form>
            <p><a href="index.php">Volver al inicio</a></p>
        </section>
    </main>
    <button id="btnSubir" title="Subir">↑</button>
    <footer><p>Proyecto escolar de prevención y convivencia.</p></footer>
    <script src="scripts.js"></script>
</body>
</html>