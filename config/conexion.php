<?php
// Datos de conexión. Si tu MySQL usa otro puerto (por ejemplo en XAMPP), cámbialo aquí.
$host    = 'localhost';
$puerto  = 3306;
$bd      = 'gestion_peliculas';
$usuario = 'root';
$clave   = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$puerto;dbname=$bd;charset=utf8mb4",
        $usuario,
        $clave,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('No se pudo conectar a la base de datos. Revisa config/conexion.php y que MySQL esté encendido.');
}

session_start();

// Escapa el texto antes de mostrarlo en pantalla
function e($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Guarda un mensaje en la sesión para mostrarlo en la siguiente página
function mensaje($tipo, $texto) {
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
}

// Cuenta los caracteres de un texto (usa mbstring si está disponible)
function largo($texto) {
    return function_exists('mb_strlen') ? mb_strlen($texto, 'UTF-8') : strlen(utf8_decode($texto));
}
