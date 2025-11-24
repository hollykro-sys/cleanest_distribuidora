<?php
// install.php (eliminar después de usar)
require_once 'config/database.php';

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET,
        DB_USER, 
        DB_PASS
    );
    
    // Crear base de datos
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE " . DB_NAME);
    
    // Aquí irían todas las CREATE TABLE...
    
    echo "✅ Instalación completada correctamente";
    
} catch(PDOException $e) {
    echo "❌ Error de instalación: " . $e->getMessage();
}
?>