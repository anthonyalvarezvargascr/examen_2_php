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

$correo = isset($data['correo']) ? trim($data['correo']) : '';
$contrasena = isset($data['contrasena']) ? $data['contrasena'] : '';

if (empty($correo) || empty($contrasena) || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    responder(false, "Correo electrónico o contraseña inválidos.", 400); 
}

$contrasena_hash = password_hash($contrasena, PASSWORD_BCRYPT);

$sql = "INSERT INTO usuarios (nombre_usuario, contrasena_hash) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $correo, $contrasena_hash); 

if ($stmt->execute()) {
    responder(true, "Usuario registrado correctamente. Ya puede iniciar sesión.", 201);
} else {
    
    if ($conn->errno === 1062) {
        responder(false, "Este correo electrónico ya está registrado.", 409); 
    }
    error_log("Error de registro en DB: " . $stmt->error);
    responder(false, "Error interno del servidor.", 500); 
}
$stmt->close();
$conn->close();
?>