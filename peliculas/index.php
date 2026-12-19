<?php
require_once '../config/conexion.php';

$sql = 'SELECT p.pelicula_id, p.titulo, p.genero, p.anio, p.director,
               COUNT(pa.id) AS total_actores
        FROM Peliculas p
        LEFT JOIN Pelicula_Actor pa ON pa.pelicula_id = p.pelicula_id
        GROUP BY p.pelicula_id, p.titulo, p.genero, p.anio, p.director
        ORDER BY p.titulo';
$peliculas = $pdo->query($sql)->fetchAll();

$base = '../';
$titulo = 'Películas';
include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="titulo-pagina mb-0">Películas</h2>
  <a href="formulario.php" class="btn btn-azul">Nueva película</a>
</div>

<div class="table-responsive shadow-sm">
<table class="table tabla-azul align-middle mb-0">
  <thead>
    <tr><th>ID</th><th>Título</th><th>Género</th><th>Año</th><th>Director</th><th>Actores</th><th class="text-end">Acciones</th></tr>
  </thead>
  <tbody>
  <?php if (!$peliculas): ?>
    <tr><td colspan="7" class="text-center py-4">Todavía no hay películas registradas.</td></tr>
  <?php endif; ?>
  <?php foreach ($peliculas as $p): ?>
    <tr>
      <td><?= $p['pelicula_id'] ?></td>
      <td><?= e($p['titulo']) ?></td>
      <td><?= e($p['genero']) ?></td>
      <td><?= e($p['anio']) ?></td>
      <td><?= e($p['director']) ?></td>
      <td><?= $p['total_actores'] ?></td>
      <td class="text-end">
        <a href="reparto.php?id=<?= $p['pelicula_id'] ?>" class="btn btn-sm btn-azul">Reparto</a>
        <a href="formulario.php?id=<?= $p['pelicula_id'] ?>" class="btn btn-sm btn-warning">Editar</a>
        <form action="eliminar.php" method="post" class="d-inline"
              onsubmit="return confirm('¿Seguro que quieres eliminar esta película? Se quitarán también sus actores asignados.');">
          <input type="hidden" name="id" value="<?= $p['pelicula_id'] ?>">
          <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php include '../includes/footer.php'; ?>
