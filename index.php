<?php
require_once 'config/conexion.php';

$totalPeliculas = $pdo->query('SELECT COUNT(*) FROM Peliculas')->fetchColumn();
$totalActores   = $pdo->query('SELECT COUNT(*) FROM Actores')->fetchColumn();
$totalReparto   = $pdo->query('SELECT COUNT(*) FROM Pelicula_Actor')->fetchColumn();

$base = '';
$titulo = 'Inicio';
include 'includes/header.php';
?>
<h1 class="titulo-pagina mb-1">Sistema de Gestión de Películas</h1>
<p class="text-muted mb-4">Aquí se administran las películas, los actores y qué actor participa en cada película.</p>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card tarjeta-resumen shadow-sm"><div class="card-body">
      <div class="numero"><?= $totalPeliculas ?></div>
      <div>Películas registradas</div>
      <a href="peliculas/index.php" class="btn btn-azul btn-sm mt-3">Ver películas</a>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card tarjeta-resumen shadow-sm"><div class="card-body">
      <div class="numero"><?= $totalActores ?></div>
      <div>Actores registrados</div>
      <a href="actores/index.php" class="btn btn-azul btn-sm mt-3">Ver actores</a>
    </div></div>
  </div>
  <div class="col-md-4">
    <div class="card tarjeta-resumen shadow-sm"><div class="card-body">
      <div class="numero"><?= $totalReparto ?></div>
      <div>Participaciones (actor en película)</div>
    </div></div>
  </div>
</div>

<div class="card shadow-sm"><div class="card-body">
  <h5 class="titulo-pagina">¿Cómo se usa?</h5>
  <ol class="mb-0">
    <li>Registra las películas en la sección Películas.</li>
    <li>Registra los actores en la sección Actores.</li>
    <li>Entra al reparto de una película para asignarle sus actores y el personaje que interpretan.</li>
  </ol>
</div></div>
<?php include 'includes/footer.php'; ?>
