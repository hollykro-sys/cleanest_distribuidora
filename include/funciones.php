<?php
/**
 * Funciones Auxiliares - Cleanest Distribuidora
 */

// Evitar acceso directo
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Sanitizar datos de entrada
 */
function sanitizar($dato) {
    if (is_array($dato)) {
        return array_map('sanitizar', $dato);
    }
    return htmlspecialchars(trim($dato), ENT_QUOTES, 'UTF-8');
}

/**
 * Formatear precio en formato Colombiano
 */
function formatoPrecio($precio) {
    return '$' . number_format($precio, 0, ',', '.');
}

/**
 * Obtener ruta completa de imagen de producto
 */
function obtenerRutaImagen($categoria, $imagen) {
    if (empty($imagen)) {
        return IMAGES_PATH . '/placeholder.jpg';
    }
    return IMAGES_PATH . "/productos/{$categoria}/{$imagen}";
}

/**
 * Validar email
 */
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validar teléfono colombiano
 */
function validarTelefono($telefono) {
    // Eliminar espacios y caracteres especiales
    $telefono = preg_replace('/[^0-9]/', '', $telefono);
    
    // Validar formato colombiano: 10 dígitos
    if (strlen($telefono) === 10) {
        return $telefono;
    }
    
    return false;
}

/**
 * Obtener categorías del sistema
 */
function getCategorias() {
    return [
        'aseo' => [
            'nombre' => 'Productos de Aseo', 
            'icono' => 'fas fa-soap',
            'descripcion' => 'Encuentra los mejores productos para el cuidado personal y del hogar',
            'slug' => 'aseo'
        ],
        'complementos' => [
            'nombre' => 'Complementos y Accesorios', 
            'icono' => 'fas fa-tools',
            'descripcion' => 'Todo lo que necesitas para complementar tu limpieza',
            'slug' => 'complementos'
        ],
        'desechables' => [
            'nombre' => 'Productos Desechables', 
            'icono' => 'fas fa-toilet-paper',
            'descripcion' => 'Productos desechables de la más alta calidad',
            'slug' => 'desechables'
        ],
        'lavado' => [
            'nombre' => 'Productos de Lavado', 
            'icono' => 'fas fa-tshirt',
            'descripcion' => 'Productos especializados para el lavado y cuidado de prendas',
            'slug' => 'lavado'
        ],
        'limpieza' => [
            'nombre' => 'Productos de Limpieza', 
            'icono' => 'fas fa-broom',
            'descripcion' => 'Productos profesionales para limpieza general',
            'slug' => 'limpieza'
        ]
    ];
}

/**
 * Obtener información de una categoría específica
 */
function getCategoria($slug) {
    $categorias = getCategorias();
    return $categorias[$slug] ?? null;
}

/**
 * Generar número de pedido único
 */
function generarNumeroPedido() {
    return 'PED-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

/**
 * Calcular total del carrito
 */
function calcularTotalCarrito($carrito) {
    $total = 0;
    foreach ($carrito as $item) {
        $precio = floatval(str_replace(['$', '.'], '', $item['price']));
        $total += $precio * $item['quantity'];
    }
    return $total;
}

/**
 * Enviar email de contacto
 */
function enviarEmailContacto($datos) {
    $para = SITE_EMAIL;
    $asunto = "Nuevo mensaje de contacto: " . $datos['asunto'];
    
    $mensaje = "
    <html>
    <head>
        <title>Nuevo mensaje de contacto</title>
    </head>
    <body>
        <h2>Nuevo mensaje de contacto desde el sitio web</h2>
        <p><strong>Nombre:</strong> {$datos['nombre']}</p>
        <p><strong>Email:</strong> {$datos['email']}</p>
        <p><strong>Teléfono:</strong> {$datos['telefono']}</p>
        <p><strong>Asunto:</strong> {$datos['asunto']}</p>
        <p><strong>Mensaje:</strong></p>
        <p>{$datos['mensaje']}</p>
        <hr>
        <p><small>Enviado el: " . date('d/m/Y H:i:s') . "</small></p>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . SITE_EMAIL . "\r\n";
    $headers .= "Reply-To: " . $datos['email'] . "\r\n";
    
    return mail($para, $asunto, $mensaje, $headers);
}

/**
 * Log de actividades (para debugging)
 */
function logActivity($mensaje, $tipo = 'info') {
    $logFile = BASE_PATH . '/logs/activity.log';
    $timestamp = date('Y-m-d H:i:s');
    $mensajeFormateado = "[$timestamp] [$tipo] $mensaje" . PHP_EOL;
    
    // Crear directorio de logs si no existe
    if (!is_dir(dirname($logFile))) {
        mkdir(dirname($logFile), 0755, true);
    }
    
    file_put_contents($logFile, $mensajeFormateado, FILE_APPEND | LOCK_EX);
}

/**
 * Redireccionar a una URL
 */
function redirect($url, $statusCode = 302) {
    header('Location: ' . $url, true, $statusCode);
    exit();
}

/**
 * Obtener la URL actual
 */
function currentUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    return $protocol . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Generar token CSRF
 */
function generateCsrfToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validar token CSRF
 */
function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Formatear fecha en español
 */
function formatoFecha($fecha, $formato = 'completo') {
    $formats = [
        'completo' => 'd/m/Y H:i:s',
        'fecha' => 'd/m/Y',
        'hora' => 'H:i:s',
        'corta' => 'd/m/Y'
    ];
    
    $format = $formats[$formato] ?? $formats['completo'];
    return date($format, strtotime($fecha));
}

/**
 * Obtener información del cliente
 */
function getClientInfo() {
    return [
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
        'referer' => $_SERVER['HTTP_REFERER'] ?? 'Direct',
        'timestamp' => date('Y-m-d H:i:s')
    ];
}

?>