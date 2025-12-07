<?php
require_once 'config.php';

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *"); 

function responder($success, $message, $http_code = 200) {
    http_response_code($http_code);
    echo json_encode(["success" => $success, "message" => $message]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, "Método no permitido.", 405); 
}

$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if (empty($data['nombre']) || empty($data['correo']) || empty($data['asunto']) || empty($data['mensaje']) || empty($data['categoria'])) {
    responder(false, "Todos los campos son obligatorios.", 400); 
}

$nombre = htmlspecialchars(trim($data['nombre']), ENT_QUOTES, 'UTF-8');
$correo = filter_var(trim($data['correo']), FILTER_SANITIZE_EMAIL);
$asunto = htmlspecialchars(trim($data['asunto']), ENT_QUOTES, 'UTF-8');
$mensaje = htmlspecialchars(trim($data['mensaje']), ENT_QUOTES, 'UTF-8');
$categoria = htmlspecialchars(trim($data['categoria']), ENT_QUOTES, 'UTF-8');

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    responder(false, "El formato del correo electrónico es inválido.", 400);
}

$sql = "INSERT INTO formularios_contacto 
            (nombre, correo_electronico, asunto, mensaje, categoria) 
        VALUES 
            (?, ?, ?, ?, ?)";
            
$stmt = $conn->prepare($sql);

$stmt->bind_param("sssss", $nombre, $correo, $asunto, $mensaje, $categoria);

if ($stmt->execute()) {
    
    responder(true, "Contacto registrado correctamente.");
} else {

    error_log("Error de inserción en DB: " . $stmt->error); 
    responder(false, "Error interno al registrar el contacto. Intente más tarde.", 500); 
}

$stmt->close();
$conn->close();
?>