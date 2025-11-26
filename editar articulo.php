<?php
require 'db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Obtener ID del artículo
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("❌ ID de artículo no válido.");
}

// Consultar datos actuales del artículo
$stmt = $mysqli->prepare("SELECT titulo, contenido FROM articulos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$articulo = $result->fetch_assoc();
$stmt->close();

if (!$articulo) {
    die("❌ Artículo no encontrado.");
}

// Procesar formulario de actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo']);
    $contenido = trim($_POST['contenido']);

    if ($titulo === '') {
        $error = "⚠️ El título no puede estar vacío.";
    } else {
        $stmt = $mysqli->prepare("UPDATE articulos SET titulo=?, contenido=? WHERE id=?");
        $stmt->bind_param("ssi", $titulo, $contenido, $id);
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
<title>Editar Artículo</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h1>✏️ Editar Artículo</h1>

    <?php if (!empty($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="titulo" value="<?= htmlspecialchars($articulo['titulo']) ?>" required maxlength="255">
        <textarea name="contenido" rows="6"><?= htmlspecialchars($articulo['contenido']) ?></textarea>
        <button type="submit">Guardar Cambios</button>
    </form>

    <a href="panel.php" class="btn">← Volver al Panel</a>
</div>
</body>
</html>
