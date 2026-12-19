<?php
require_once '../config/conexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$errores = [];
$a = ['nombre' => '', 'apellido' => '', 'fecha_nacimiento' => '', 'nacionalidad' => ''];

if ($id) {
    $st = $pdo->prepare('SELECT * FROM Actores WHERE actor_id = ?');
    $st->execute([$id]);
    $fila = $st->fetch();
    if (!$fila) {
        mensaje('danger', 'El actor que buscas no existe.');
        header('Location: index.php');
        exit;
    }
    $a = $fila;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a['nombre']           = trim($_POST['nombre'] ?? '');
    $a['apellido']         = trim($_POST['apellido'] ?? '');
    $a['fecha_nacimiento'] = trim($_POST['fecha_nacimiento'] ?? '');
    $a['nacionalidad']     = trim($_POST['nacionalidad'] ?? '');

    if ($a['nombre'] === '' || largo($a['nombre']) > 80) {
        $errores[] = 'El nombre es obligatorio y no puede pasar de 80 caracteres.';
    }
    if ($a['apellido'] === '' || largo($a['apellido']) > 80) {
        $errores[] = 'El apellido es obligatorio y no puede pasar de 80 caracteres.';
    }
    $fecha = DateTime::createFromFormat('Y-m-d', $a['fecha_nacimiento']);
    if (!$fecha || $fecha->format('Y-m-d') !== $a['fecha_nacimiento']) {
        $errores[] = 'La fecha de nacimiento no es válida.';
    } elseif ($fecha > new DateTime('today')) {
        $errores[] = 'La fecha de nacimiento no puede ser futura.';
    }
    if ($a['nacionalidad'] === '' || largo($a['nacionalidad']) > 60) {
        $errores[] = 'La nacionalidad es obligatoria y no puede pasar de 60 caracteres.';
    }

    if (!$errores) {
        if ($id) {
            $st = $pdo->prepare('UPDATE Actores SET nombre = ?, apellido = ?, fecha_nacimiento = ?, nacionalidad = ? WHERE actor_id = ?');
            $st->execute([$a['nombre'], $a['apellido'], $a['fecha_nacimiento'], $a['nacionalidad'], $id]);
            mensaje('success', 'Actor actualizado correctamente.');
        } else {
            $st = $pdo->prepare('INSERT INTO Actores (nombre, apellido, fecha_nacimiento, nacionalidad) VALUES (?, ?, ?, ?)');
            $st->execute([$a['nombre'], $a['apellido'], $a['fecha_nacimiento'], $a['nacionalidad']]);
            mensaje('success', 'Actor registrado correctamente.');
        }
        header('Location: index.php');
        exit;
    }
}

$base = '../';
$titulo = $id ? 'Editar actor' : 'Nuevo actor';
include '../includes/header.php';
?>
<h2 class="titulo-pagina mb-3"><?= $titulo ?></h2>

<?php if ($errores): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($errores as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="post" class="card shadow-sm"><div class="card-body row g-3">
  <div class="col-md-6">
    <label class="form-label">Nombre</label>
    <input type="text" name="nombre" class="form-control" maxlength="80" required value="<?= e($a['nombre']) ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">Apellido</label>
    <input type="text" name="apellido" class="form-control" maxlength="80" required value="<?= e($a['apellido']) ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">Fecha de nacimiento</label>
    <input type="date" name="fecha_nacimiento" class="form-control" max="<?= date('Y-m-d') ?>" required value="<?= e($a['fecha_nacimiento']) ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">Nacionalidad</label>
    <input type="text" name="nacionalidad" class="form-control" maxlength="60" required value="<?= e($a['nacionalidad']) ?>">
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-azul">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </div>
</div></form>
<?php include '../includes/footer.php'; ?>
