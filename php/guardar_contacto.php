<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener datos JSON
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if ($data) {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($db) {
            try {
                $query = "INSERT INTO contactos (nombre, email, telefono, asunto, mensaje, newsletter, fecha_creacion) 
                          VALUES (:nombre, :email, :telefono, :asunto, :mensaje, :newsletter, NOW())";
                
                $stmt = $db->prepare($query);
                $stmt->bindParam(':nombre', $data['name']);
                $stmt->bindParam(':email', $data['email']);
                $stmt->bindParam(':telefono', $data['phone']);
                $stmt->bindParam(':asunto', $data['subject']);
                $stmt->bindParam(':mensaje', $data['message']);
                $stmt->bindParam(':newsletter', $data['newsletter']);
                
                if ($stmt->execute()) {
                    echo json_encode(['success' => true, 'message' => 'Mensaje enviado correctamente']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Error al guardar el mensaje']);
                }
            } catch(PDOException $e) {
                echo json_encode(['success' => false, 'message' => 'Error de base de datos: ' . $e->getMessage()]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Error de conexión a la base de datos']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
?>