<?php
require_once __DIR__ . '/conexion.php';

try {
    // Intentar obtener la conexión
    $pdo = getPDO();
    echo "¡Conexión exitosa a la base de datos!<br>";
    
    // Intentar hacer una consulta simple
    $stmt = $pdo->query("SELECT VERSION() as version");
    $version = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Versión de MySQL: " . $version['version'];
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>