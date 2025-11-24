<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Incluir modelos y configuración
include_once '../config/database.php';
include_once '../models/ContactoModel.php';

// Manejar preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    http_response_code(503);
    echo json_encode(array("message" => "Error de conexión a la base de datos"));
    exit();
}

$contactoModel = new ContactoModel($db);

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Obtener mensajes (para administración)
        if (isset($_GET['id'])) {
            $mensaje = $contactoModel->obtenerPorId($_GET['id']);
            if ($mensaje) {
                http_response_code(200);
                echo json_encode($mensaje);
            } else {
                http_response_code(404);
                echo json_encode(array("message" => "Mensaje no encontrado"));
            }
        } else {
            $mensajes = $contactoModel->obtenerTodos();
            http_response_code(200);
            echo json_encode(array(
                "success" => true,
                "data" => $mensajes,
                "count" => count($mensajes)
            ));
        }
        break;

    case 'POST':
        // Crear nuevo mensaje de contacto
        $data = json_decode(file_get_contents("php://input"), true);
        
        // Si no llega JSON, usar POST normal
        if ($data === null) {
            $data = $_POST;
        }

        // Validar datos
        $errores = $contactoModel->validarDatos($data);

        if (empty($errores)) {
            $id = $contactoModel->crear($data);
            
            if ($id) {
                http_response_code(201);
                echo json_encode(array(
                    "success" => true,
                    "message" => "Mensaje enviado correctamente",
                    "id" => $id
                ));
            } else {
                http_response_code(500);
                echo json_encode(array(
                    "success" => false,
                    "message" => "Error al guardar el mensaje"
                ));
            }
        } else {
            http_response_code(400);
            echo json_encode(array(
                "success" => false,
                "message" => "Errores de validación",
                "errors" => $errores
            ));
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(array("message" => "Método no permitido"));
        break;
}
?>