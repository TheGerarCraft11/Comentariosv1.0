<?php
require 'db.php';

$id = $_GET['id'] ?? 0;
if ($id) {
    $stmt = $mysqli->prepare("DELETE FROM articulos WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: panel.php");
exit;
