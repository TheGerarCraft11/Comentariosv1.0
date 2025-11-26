<?php
require 'db.php';

// Mostrar errores para depuración (puedes quitar esto en producción)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $contenido = trim($_POST['contenido']);
    $fecha = date('Y-m-d H:i:s');

    if ($titulo === '') {
        $error = "⚠️ El título no puede estar vacío.";
    } else {
        // Insertar el artículo
        $stmt = $mysqli->prepare("INSERT INTO articulos (titulo, contenido, fecha) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $titulo, $contenido, $fecha);
        $stmt->execute();
        $stmt->close();

        header("Location: panel.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agregar Artículo</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>📰 Agregar Nuevo Artículo</h1>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="titulo" placeholder="Título del artículo" required maxlength="255">
        <textarea name="contenido" placeholder="Contenido del artículo (opcional)" rows="6"></textarea>
        <button type="submit">Agregar Artículo</button>
    </form>

    <a href="panel.php" class="btn">← Volver al Panel</a>
</div>
</body>
</html>
