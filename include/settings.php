<?php
// settings.php - Configuración general del sistema

// Evitar acceso directo
if (!defined('ABSPATH')) {
    define('ABSPATH', dirname(__FILE__) . '/');
}

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'cleanest_distribuidora');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuración del sitio
define('SITE_NAME', 'Cleanest Distribuidora');
define('SITE_URL', 'http://localhost/cleanest');
define('SITE_EMAIL', 'cleanest2016@hotmail.com');

// Configuración de horarios
define('OPENING_HOUR', '6:00');
define('CLOSING_HOUR', '11:59');
define('BUSINESS_DAYS', ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes']);

// Configuración de productos
define('ITEMS_PER_PAGE', 12);
define('MAX_CART_ITEMS', 50);
define('CURRENCY', 'COP');

// Configuración de contacto
define('BUSINESS_PHONE', '+6024063104');
define('BUSINESS_ADDRESS', 'Cra 42A 13C-46 B/Guabal, Cali, Colombia');
define('BUSINESS_HOURS', 'Lunes a Viernes: 8:00 AM - 6:00 PM, Sábados: 8:00 AM - 2:00 PM');

// Configuración de correo
define('SMTP_HOST', 'smtp.hotmail.com');
define('SMTP_USER', 'cleanest2016@hotmail.com');
define('SMTP_PASS', 'tu_password');
define('SMTP_PORT', 587);

// Estados de pedidos
define('ORDER_PENDING', 'pendiente');
define('ORDER_PROCESSING', 'procesando');
define('ORDER_SHIPPED', 'enviado');
define('ORDER_DELIVERED', 'entregado');
define('ORDER_CANCELLED', 'cancelado');

// Métodos de pago
define('PAYMENT_CASH', 'efectivo');
define('PAYMENT_CARD', 'tarjeta');
define('PAYMENT_TRANSFER', 'transferencia');

// Rutas de archivos
define('BASE_PATH', ABSPATH);
define('IMAGES_PATH', SITE_URL . '/imagenes');
define('UPLOADS_DIR', 'uploads/');
define('PRODUCT_IMAGES_DIR', 'imagenes/productos/');
define('INVOICES_DIR', 'facturas/');

// Configuración de seguridad
define('SESSION_TIMEOUT', 3600); // 1 hora en segundos
define('MAX_LOGIN_ATTEMPTS', 5);
define('PASSWORD_MIN_LENGTH', 8);

// Mostrar errores (cambiar a false en producción)
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Incluir funciones auxiliares
require_once 'funciones.php';

// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Conexión a la base de datos
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    error_log("Error de conexión: " . $e->getMessage());
    if (DEBUG_MODE) {
        die("Error de conexión a la base de datos: " . $e->getMessage());
    } else {
        die("Error de conexión a la base de datos. Por favor, intente más tarde.");
    }
}
?>