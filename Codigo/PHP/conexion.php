<?php
// conexion.php
// Conexión PDO a la base de datos 'proyectofinalbdmm'

define('DB_HOST', '127.0.0.1'); // o 'localhost'
define('DB_NAME', 'proyectofinalbdmm');
define('DB_USER', 'root');      // cambiar si aplica
define('DB_PASS', '');          // cambiar si aplica

function getPDO()
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // En desarrollo mostrar el error; en producción registrar y ocultar detalles
        die('Error de conexión a la base de datos: ' . $e->getMessage());
    }
}