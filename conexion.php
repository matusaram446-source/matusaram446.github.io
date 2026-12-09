<?php
// conexion.php - Conexión PDO a la base de datos cetis112

$host    = 'localhost';
$dbname  = 'chivas112';
$usuario = 'root';
$clave   = '';          // En XAMPP por defecto root no tiene contraseña

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $usuario,
        $clave,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        ]
    );
} catch (PDOException $e) {
    die('❌ Error de conexión a la base de datos: ' . $e->getMessage());
}