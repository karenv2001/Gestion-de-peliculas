<?php
require_once '../config/conexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$st = $pdo->prepare('SELECT * FROM Peliculas WHERE pelicula_id = ?');
$st->execute([$id]);
$pelicula = $st->fetch();
if (!$pelicula) {
    mensaje('danger', 'La película que buscas no existe.');
    header('Location: index.php');
    exit;
}

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'asignar') {
        $actorId   = (int)($_POST['actor_id'] ?? 0);
        $personaje = trim($_POST['personaje'] ?? '');

        if ($actorId <= 0) {
            $errores[] = 'Elige un actor.';
        }
        if ($personaje === '' || largo($personaje) > 100) {
            $errores[] = 'El personaje es obligatorio y no puede pasar de 100 caracteres.';
        }

        if (!$errores) {
            $existe = $pdo->prepare('SELECT COUNT(*) FROM Actores WHERE actor_id = ?');
            $existe->execute([$actorId]);
            $repetido = $pdo->prepare('SELECT COUNT(*) FROM Pelicula_Actor WHERE pelicula_id = ? AND actor_id = ?');
            $repetido->execute([$id, $actorId]);

            if (!$existe->fetchColumn()) {
                $errores[] = 'El actor elegido no existe.';
            } elseif ($repetido->fetchColumn()) {
                $errores[] = 'Ese actor ya está asignado a esta película.';
            } else {
                $ins = $pdo->prepare('INSERT INTO Pelicula_Actor (pelicula_id, actor_id, personaje) VALUES (?, ?, ?)');
                $ins->execute([$id, $actorId, $personaje]);
                mensaje('success', 'Actor asignado a la película.');
                header("Location: reparto.php?id=$id");
                exit;
            }
        }
    }

    if ($accion === 'quitar') {
        $relacionId = (int)($_POST['relacion_id'] ?? 0);
        $del = $pdo->prepare('DELETE FROM Pelicula_Actor WHERE id = ? AND pelicula_id = ?');
        $del->execute([$relacionId, $id]);
        mensaje('success', 'Actor quitado del reparto.');
        header("Location: reparto.php?id=$id");
        exit;
    }
}

// Reparto actual
$st = $pdo->prepare('SELECT pa.id, pa.personaje, a.nombre, a.apellido, a.nacionalidad
                     FROM Pelicula_Actor pa
                     INNER JOIN Actores a ON a.actor_id = pa.actor_id
                     WHERE pa.pelicula_id = ?
                     ORDER BY a.apellido, a.nombre');
$st->execute([$id]);
$reparto = $st->fetchAll();

// Actores que todavía no están en esta película
$st = $pdo->prepare('SELECT actor_id, nombre, apellido FROM Actores
                     WHERE actor_id NOT IN (SELECT actor_id FROM Pelicula_Actor WHERE pelicula_id = ?)
                     ORDER BY apellido, nombre');
$st->execute([$id]);
$disponibles = $st->fetchAll();

$base = '../';
$titulo = 'Reparto';
include '../includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h2 class="titulo-pagina mb-0">Reparto: <?= e($pelicula['titulo']) ?></h2>
    <small class="text-muted"><?= e($pelicula['genero']) ?> | <?= e($pelicula['anio']) ?> | Dir. <?= e($pelicula['director']) ?></small>
  </div>
  <a href="index.php" class="btn btn-secondary">Volver</a>
</div>

<?php if ($errores): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errores as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="table-responsive shadow-sm">
    <table class="table tabla-azul align-middle mb-0">
      <thead><tr><th>Actor</th><th>Personaje</th><th>Nacionalidad</th><th class="text-end">Acción</th></tr></thead>
      <tbody>
      <?php if (!$reparto): ?>
        <tr><td colspan="4" class="text-center py-4">Esta película aún no tiene actores asignados.</td></tr>
      <?php endif; ?>
      <?php foreach ($reparto as $r): ?>
        <tr>
          <td><?= e($r['nombre'] . ' ' . $r['apellido']) ?></td>
          <td><?= e($r['personaje']) ?></td>
          <td><?= e($r['nacionalidad']) ?></td>
          <td class="text-end">
            <form method="post" class="d-inline" onsubmit="return confirm('¿Quitar este actor de la película?');">
              <input type="hidden" name="accion" value="quitar">
              <input type="hidden" name="relacion_id" value="<?= $r['id'] ?>">
              <button type="submit" class="btn btn-sm btn-danger">Quitar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>

  <div class="col-lg-5">
    <div class="card shadow-sm"><div class="card-body">
      <h5 class="titulo-pagina">Asignar actor</h5>
      <?php if (!$disponibles): ?>
        <p class="mb-0">No hay más actores disponibles. Puedes <a href="../actores/formulario.php">registrar uno nuevo</a>.</p>
      <?php else: ?>
      <form method="post">
        <input type="hidden" name="accion" value="asignar">
        <div class="mb-3">
          <label class="form-label">Actor</label>
          <select name="actor_id" class="form-select" required>
            <option value="">Selecciona un actor</option>
            <?php foreach ($disponibles as $a): ?>
              <option value="<?= $a['actor_id'] ?>"><?= e($a['nombre'] . ' ' . $a['apellido']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3">
          <label class="form-label">Personaje</label>
          <input type="text" name="personaje" class="form-control" maxlength="100" required>
        </div>
        <button type="submit" class="btn btn-azul">Asignar</button>
      </form>
      <?php endif; ?>
    </div></div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
