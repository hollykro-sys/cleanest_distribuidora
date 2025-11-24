<?php
class ContactoModel {
    private $conn;
    private $table_name = "mensajes_contacto";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear nuevo mensaje de contacto
    public function crear($datos) {
        $query = "INSERT INTO " . $this->table_name . " 
                 (nombre, email, asunto, mensaje, newsletter, ip_address, user_agent) 
                 VALUES (:nombre, :email, :asunto, :mensaje, :newsletter, :ip_address, :user_agent)";
        
        $stmt = $this->conn->prepare($query);

        // Sanitizar datos
        $nombre = htmlspecialchars(strip_tags($datos['nombre']));
        $email = htmlspecialchars(strip_tags($datos['email']));
        $asunto = htmlspecialchars(strip_tags($datos['asunto']));
        $mensaje = htmlspecialchars(strip_tags($datos['mensaje']));
        $newsletter = isset($datos['newsletter']) ? 1 : 0;
        $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'desconocido';

        // Vincular parámetros
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":asunto", $asunto);
        $stmt->bindParam(":mensaje", $mensaje);
        $stmt->bindParam(":newsletter", $newsletter);
        $stmt->bindParam(":ip_address", $ip_address);
        $stmt->bindParam(":user_agent", $user_agent);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    // Obtener todos los mensajes
    public function obtenerTodos() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY fecha_creacion DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Obtener mensaje por ID
    public function obtenerPorId($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Validar email
    public function validarEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    // Validar datos requeridos
    public function validarDatos($datos) {
        $errores = [];

        if (empty($datos['nombre'])) {
            $errores[] = "El nombre es obligatorio";
        }

        if (empty($datos['email'])) {
            $errores[] = "El email es obligatorio";
        } elseif (!$this->validarEmail($datos['email'])) {
            $errores[] = "El email no es válido";
        }

        if (empty($datos['asunto'])) {
            $errores[] = "El asunto es obligatorio";
        }

        if (empty($datos['mensaje'])) {
            $errores[] = "El mensaje es obligatorio";
        }

        return $errores;
    }
}
?>