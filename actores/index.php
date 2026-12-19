<?php
require_once '../config/conexion.php';

$sql = 'SELECT a.actor_id, a.nombre, a.apellido, a.fecha_nacimiento, a.nacionalidad,
               COUNT(pa.id) AS total_peliculas
        FROM Actores a
        LEFT JOIN Pelicula_Actor pa ON pa.actor_id = a.actor_id
        GROUP BY a.actor_id, a.nombre, a.apellido, a.fecha_nacimiento, a.nacionalidad
        ORDER BY a.apellido, a.nombre';
$actores = $pdo->query($sql)->fetchAll();

$base = '../';
$titulo = 'Actores';
include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="titulo-pagina mb-0">Actores</h2>
  <a href="formulario.php" class="btn btn-azul">Nuevo actor</a>
</div>

<div class="table-responsive shadow-sm">
<table class="table tabla-azul align-middle mb-0">
  <thead>
    <tr><th>ID</th><th>Nombre</th><th>Apellido</th><th>Fecha de nacimiento</th><th>Nacionalidad</th><th>Películas</th><th class="text-end">Acciones</th></tr>
  </thead>
  <tbody>
  <?php if (!$actores): ?>
    <tr><td colspan="7" class="text-center py-4">Todavía no hay actores registrados.</td></tr>
  <?php endif; ?>
  <?php foreach ($actores as $a): ?>
    <tr>
      <td><?= $a['actor_id'] ?></td>
      <td><?= e($a['nombre']) ?></td>
      <td><?= e($a['apellido']) ?></td>
      <td><?= e(date('d/m/Y', strtotime($a['fecha_nacimiento']))) ?></td>
      <td><?= e($a['nacionalidad']) ?></td>
      <td><?= $a['total_peliculas'] ?></td>
      <td class="text-end">
        <a href="formulario.php?id=<?= $a['actor_id'] ?>" class="btn btn-sm btn-warning">Editar</a>
        <form action="eliminar.php" method="post" class="d-inline"
              onsubmit="return confirm('¿Seguro que quieres eliminar este actor? Se quitará también de las películas donde participa.');">
          <input type="hidden" name="id" value="<?= $a['actor_id'] ?>">
          <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php include '../includes/footer.php'; ?>
