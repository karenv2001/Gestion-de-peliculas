<?php
require_once '../config/conexion.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$errores = [];
$p = ['titulo' => '', 'genero' => '', 'anio' => '', 'director' => ''];

// Si viene un id, es edición: se cargan los datos actuales
if ($id) {
    $st = $pdo->prepare('SELECT * FROM Peliculas WHERE pelicula_id = ?');
    $st->execute([$id]);
    $fila = $st->fetch();
    if (!$fila) {
        mensaje('danger', 'La película que buscas no existe.');
        header('Location: index.php');
        exit;
    }
    $p = $fila;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $p['titulo']   = trim($_POST['titulo'] ?? '');
    $p['genero']   = trim($_POST['genero'] ?? '');
    $p['anio']     = trim($_POST['anio'] ?? '');
    $p['director'] = trim($_POST['director'] ?? '');

    if ($p['titulo'] === '' || largo($p['titulo']) > 150) {
        $errores[] = 'El título es obligatorio y no puede pasar de 150 caracteres.';
    }
    if ($p['genero'] === '' || largo($p['genero']) > 60) {
        $errores[] = 'El género es obligatorio y no puede pasar de 60 caracteres.';
    }
    $anioMax = (int)date('Y') + 5;
    if (!ctype_digit($p['anio']) || (int)$p['anio'] < 1888 || (int)$p['anio'] > $anioMax) {
        $errores[] = "El año debe ser un número entre 1888 y $anioMax.";
    }
    if ($p['director'] === '' || largo($p['director']) > 100) {
        $errores[] = 'El director es obligatorio y no puede pasar de 100 caracteres.';
    }

    if (!$errores) {
        if ($id) {
            $st = $pdo->prepare('UPDATE Peliculas SET titulo = ?, genero = ?, anio = ?, director = ? WHERE pelicula_id = ?');
            $st->execute([$p['titulo'], $p['genero'], $p['anio'], $p['director'], $id]);
            mensaje('success', 'Película actualizada correctamente.');
        } else {
            $st = $pdo->prepare('INSERT INTO Peliculas (titulo, genero, anio, director) VALUES (?, ?, ?, ?)');
            $st->execute([$p['titulo'], $p['genero'], $p['anio'], $p['director']]);
            mensaje('success', 'Película registrada correctamente.');
        }
        header('Location: index.php');
        exit;
    }
}

$base = '../';
$titulo = $id ? 'Editar película' : 'Nueva película';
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
  <div class="col-md-8">
    <label class="form-label">Título</label>
    <input type="text" name="titulo" class="form-control" maxlength="150" required value="<?= e($p['titulo']) ?>">
  </div>
  <div class="col-md-4">
    <label class="form-label">Género</label>
    <input type="text" name="genero" class="form-control" maxlength="60" required value="<?= e($p['genero']) ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label">Año</label>
    <input type="number" name="anio" class="form-control" min="1888" max="<?= (int)date('Y') + 5 ?>" required value="<?= e($p['anio']) ?>">
  </div>
  <div class="col-md-9">
    <label class="form-label">Director</label>
    <input type="text" name="director" class="form-control" maxlength="100" required value="<?= e($p['director']) ?>">
  </div>
  <div class="col-12">
    <button type="submit" class="btn btn-azul">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Cancelar</a>
  </div>
</div></form>
<?php include '../includes/footer.php'; ?>
