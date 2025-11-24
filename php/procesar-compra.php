<?php
/**
 * Procesamiento de Compras - Cleanest Distribuidora
 */

require_once 'settings.php';

// Verificar si es una solicitud POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    exit('Método no permitido');
}

// Verificar token CSRF
if (!isset($_POST['csrf_token']) || !validateCsrfToken($_POST['csrf_token'])) {
    $_SESSION['error'] = 'Token de seguridad inválido.';
    redirect('carrito.php?error=csrf');
    exit;
}

// Verificar carrito
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    $_SESSION['error'] = 'El carrito está vacío.';
    redirect('carrito.php?error=carrito_vacio');
    exit;
}

// Validar datos del formulario
$campos_requeridos = [
    'nombre' => 'Nombre completo',
    'email' => 'Correo electrónico', 
    'telefono' => 'Teléfono',
    'direccion' => 'Dirección de envío',
    'ciudad' => 'Ciudad',
    'metodo_pago' => 'Método de pago'
];

$errores = [];
$datos_formulario = [];

foreach ($campos_requeridos as $campo => $etiqueta) {
    if (empty($_POST[$campo])) {
        $errores[] = "El campo {$etiqueta} es obligatorio";
    } else {
        $datos_formulario[$campo] = sanitizar($_POST[$campo]);
        
        // Validaciones específicas
        if ($campo === 'email' && !validarEmail($datos_formulario[$campo])) {
            $errores[] = "El formato del correo electrónico no es válido";
        }
        
        if ($campo === 'telefono') {
            $telefono_validado = validarTelefono($datos_formulario[$campo]);
            if (!$telefono_validado) {
                $errores[] = "El formato del teléfono no es válido. Debe ser un número colombiano de 10 dígitos.";
            } else {
                $datos_formulario[$campo] = $telefono_validado;
            }
        }
    }
}

// Campos opcionales
$campos_opcionales = ['comentarios', 'referencia_pago', 'empresa'];
foreach ($campos_opcionales as $campo) {
    $datos_formulario[$campo] = isset($_POST[$campo]) ? sanitizar($_POST[$campo]) : '';
}

// Si hay errores, redirigir con mensajes
if (!empty($errores)) {
    $_SESSION['errores_formulario'] = $errores;
    $_SESSION['datos_formulario'] = $datos_formulario;
    redirect('checkout.php?error=datos_invalidos');
    exit;
}

try {
    // Iniciar transacción
    $pdo->beginTransaction();
    
    // Calcular totales del carrito
    $subtotal = 0;
    $total_items = 0;
    
    foreach ($_SESSION['carrito'] as $item) {
        $precio = floatval(str_replace(['$', '.', ','], '', $item['precio']));
        $subtotal += $precio * $item['cantidad'];
        $total_items += $item['cantidad'];
    }
    
    // Calcular IVA (19% Colombia)
    $iva = $subtotal * (IVA_PORCENTAJE / 100);
    $total = $subtotal + $iva;
    
    // Generar número de pedido único
    $numero_pedido = generarNumeroPedido();
    
    // Insertar pedido en la base de datos
    $stmt = $pdo->prepare("
        INSERT INTO pedidos (
            numero_pedido, 
            cliente_nombre, 
            cliente_empresa,
            cliente_email, 
            cliente_telefono, 
            direccion_envio, 
            ciudad, 
            comentarios, 
            metodo_pago, 
            referencia_pago, 
            subtotal, 
            iva, 
            total, 
            total_items, 
            estado, 
            fecha_creacion,
            ip_cliente,
            user_agent
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?)
    ");
    
    $info_cliente = getClientInfo();
    
    $stmt->execute([
        $numero_pedido,
        $datos_formulario['nombre'],
        $datos_formulario['empresa'],
        $datos_formulario['email'],
        $datos_formulario['telefono'],
        $datos_formulario['direccion'],
        $datos_formulario['ciudad'],
        $datos_formulario['comentarios'],
        $datos_formulario['metodo_pago'],
        $datos_formulario['referencia_pago'],
        $subtotal,
        $iva,
        $total,
        $total_items,
        PEDIDO_PENDIENTE,
        $info_cliente['ip'],
        $info_cliente['user_agent']
    ]);
    
    $pedido_id = $pdo->lastInsertId();
    
    // Insertar items del pedido
    $stmt_items = $pdo->prepare("
        INSERT INTO pedido_items (
            pedido_id, 
            producto_id, 
            producto_nombre, 
            producto_categoria,
            cantidad, 
            precio_unitario, 
            subtotal,
            iva_item,
            total_item
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($_SESSION['carrito'] as $producto_id => $item) {
        $precio_unitario = floatval(str_replace(['$', '.', ','], '', $item['precio']));
        $subtotal_item = $precio_unitario * $item['cantidad'];
        $iva_item = $subtotal_item * (IVA_PORCENTAJE / 100);
        $total_item = $subtotal_item + $iva_item;
        
        $stmt_items->execute([
            $pedido_id,
            $producto_id,
            $item['nombre'],
            $item['categoria'] ?? 'general',
            $item['cantidad'],
            $precio_unitario,
            $subtotal_item,
            $iva_item,
            $total_item
        ]);
        
        // Actualizar stock si es necesario
        if (isset($item['actualizar_stock']) && $item['actualizar_stock']) {
            $stmt_stock = $pdo->prepare("
                UPDATE productos 
                SET stock = stock - ?, 
                    ultima_actualizacion = NOW()
                WHERE id = ? AND stock >= ?
            ");
            $stmt_stock->execute([$item['cantidad'], $producto_id, $item['cantidad']]);
        }
    }
    
    // Confirmar transacción
    $pdo->commit();
    
    // Registrar actividad
    logActivity("Pedido creado: {$numero_pedido} - Cliente: {$datos_formulario['nombre']} - Total: " . formatoPrecio($total), 'pedido');
    
    // Enviar email de confirmación
    if (enviarEmailConfirmacionPedido($datos_formulario, $numero_pedido, $total)) {
        logActivity("Email de confirmación enviado para pedido: {$numero_pedido}", 'email');
    } else {
        logActivity("Error al enviar email de confirmación para pedido: {$numero_pedido}", 'error');
    }
    
    // Limpiar carrito
    unset($_SESSION['carrito']);
    
    // Guardar datos para mostrar en la confirmación
    $_SESSION['ultimo_pedido'] = [
        'numero_pedido' => $numero_pedido,
        'total' => $total,
        'cliente_nombre' => $datos_formulario['nombre'],
        'fecha' => date('d/m/Y H:i'),
        'metodo_pago' => $datos_formulario['metodo_pago']
    ];
    
    // Regenerar token CSRF
    generateCsrfToken();
    
    // Redirigir a página de confirmación
    redirect('confirmacion-pedido.php?pedido=' . urlencode($numero_pedido));
    exit;
    
} catch (Exception $e) {
    // Revertir transacción en caso de error
    $pdo->rollBack();
    
    // Log del error
    logActivity("Error al procesar pedido: " . $e->getMessage(), 'error');
    
    $_SESSION['errores_formulario'] = ['Ocurrió un error al procesar su pedido. Por favor, intente nuevamente.'];
    $_SESSION['datos_formulario'] = $datos_formulario;
    redirect('checkout.php?error=procesamiento');
    exit;
}

/**
 * Envía email de confirmación de pedido
 */
function enviarEmailConfirmacionPedido($datos_cliente, $numero_pedido, $total) {
    $para = $datos_cliente['email'];
    $asunto = "✅ Confirmación de Pedido #{$numero_pedido} - " . SITE_NAME;
    
    $mensaje = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <title>Confirmación de Pedido</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #2c5aa0; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
            .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
            .footer { background: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #666; }
            .resumen { background: white; padding: 15px; border-radius: 5px; margin: 15px 0; }
            .total { font-size: 18px; font-weight: bold; color: #2c5aa0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>" . SITE_NAME . "</h1>
                <h2>¡Gracias por tu pedido!</h2>
            </div>
            
            <div class='content'>
                <p>Hola <strong>{$datos_cliente['nombre']}</strong>,</p>
                
                <p>Hemos recibido tu pedido correctamente y está siendo procesado.</p>
                
                <div class='resumen'>
                    <h3>Resumen del Pedido</h3>
                    <p><strong>Número de Pedido:</strong> {$numero_pedido}</p>
                    <p><strong>Fecha:</strong> " . date('d/m/Y H:i') . "</p>
                    <p><strong>Método de Pago:</strong> " . ucfirst($datos_cliente['metodo_pago']) . "</p>
                    <p class='total'>Total: " . formatoPrecio($total) . " " . MONEDA . "</p>
                </div>
                
                <p><strong>Información de Envío:</strong></p>
                <p>{$datos_cliente['direccion']}<br>
                {$datos_cliente['ciudad']}</p>
                
                <p>Te contactaremos pronto para coordinar la entrega y el pago.</p>
                
                <p>Si tienes alguna pregunta, no dudes en contactarnos:</p>
                <p>📞 " . SITE_PHONE . "<br>
                   📧 " . SITE_EMAIL . "</p>
            </div>
            
            <div class='footer'>
                <p>" . SITE_NAME . " - " . SITE_ADDRESS . "</p>
                <p>Teléfono: " . SITE_PHONE . " | Email: " . SITE_EMAIL . "</p>
                <p>Horario de atención: " . HORARIO_ATENCION_LABORAL . " (L-V), " . HORARIO_ATENCION_SABADOS . " (S)</p>
            </div>
        </div>
    </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: " . SITE_NAME . " <" . SITE_EMAIL . ">" . "\r\n";
    $headers .= "Reply-To: " . SITE_EMAIL . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    return mail($para, $asunto, $mensaje, $headers);
}
?>