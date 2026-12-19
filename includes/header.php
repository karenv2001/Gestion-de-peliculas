<?php
// Antes de incluir este archivo se define $base (ruta a la raíz) y $titulo
$base   = $base ?? '';
$titulo = $titulo ?? 'Gestión de Películas';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titulo) ?> | Gestión de Películas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= $base ?>assets/css/estilos.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark barra">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= $base ?>index.php">Gestión de Películas</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>index.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>peliculas/index.php">Películas</a></li>
        <li class="nav-item"><a class="nav-link" href="<?= $base ?>actores/index.php">Actores</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container my-4">
<?php if (!empty($_SESSION['mensaje'])): ?>
  <div class="alert alert-<?= e($_SESSION['mensaje']['tipo']) ?> alert-dismissible fade show" role="alert">
    <?= e($_SESSION['mensaje']['texto']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
  <?php unset($_SESSION['mensaje']); ?>
<?php endif; ?>
