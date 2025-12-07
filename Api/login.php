<?php

require_once 'config.php'; 

session_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *"); 


function responder($success, $message, $data = [], $http_code = 200) {
    http_response_code($http_code);
    echo json_encode(["success" => $success, "message" => $message, "data" => $data]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, "Método no permitido.", [], 405); 
}


$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

$correo = isset($data['correo']) ? trim($data['correo']) : '';
$contrasena = isset($data['contrasena']) ? $data['contrasena'] : '';

if (empty($correo) || empty($contrasena)) {
    responder(false, "Usuario y contraseña son obligatorios.", [], 400); 
}

$sql = "SELECT contrasena_hash FROM usuarios WHERE nombre_usuario = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log("Error de preparación de SQL: " . $conn->error);
    responder(false, "Error interno al procesar la solicitud.", [], 500);
}

$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    $hash_almacenado = $row['contrasena_hash']; 

    // verificar la contraseña 
    if (password_verify($contrasena, $hash_almacenado)) {
        
        
        $_SESSION['usuario_autenticado'] = true;
        $_SESSION['usuario_correo'] = $correo;
        
        $API_KEY_ADMIN = 'CLAVE_SECRETA_ADMIN'; 
        
        responder(true, "Inicio de sesión exitoso.", [
            "token" => $API_KEY_ADMIN, 
            "usuario" => $correo
        ], 200);

    } else {
      
        responder(false, "Credenciales incorrectas.", [], 401); 
    }
} else {
    
    responder(false, "Credenciales incorrectas.", [], 401); 
}

$stmt->close();
$conn->close();
?>