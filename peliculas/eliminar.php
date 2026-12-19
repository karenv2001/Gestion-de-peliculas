<?php
require_once '../config/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $st = $pdo->prepare('DELETE FROM Peliculas WHERE pelicula_id = ?');
    $st->execute([$id]);
    if ($st->rowCount() > 0) {
        mensaje('success', 'Película eliminada.');
    } else {
        mensaje('danger', 'No se encontró la película.');
    }
}
header('Location: index.php');
exit;
