<?php
/**
 * Base: portafolio (MySQL).
 */
$host = 'localhost';
$db   = 'portafolio';
$user = 'root';
$pass = '';

$conn = "mysql:host=$host;dbname=$db;";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($conn, $user, $pass, $options);
} catch (\PDOException $e) {
    die('Error de conexión a la base de datos.');
}