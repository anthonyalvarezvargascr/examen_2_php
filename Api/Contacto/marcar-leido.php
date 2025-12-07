<?php

require_once '../config.php'; 

header('Content-Type: application/json');
header("Access-Control-Allow-Origin: *"); 

function responder($success, $message, $data = [], $http_code = 200) {
    http_response_code($http_code);
    echo json_encode(["success" => $success, "message" => $message, "data" => $data]);
    exit();
}

session_start();

if (isset($_SESSION['usuario_autenticado']) && $_SESSION['usuario_autenticado'] === true) {
   
    $es_autenticado = true;
} else {
   
    $required_api_key = 'CLAVE_SECRETA_ADMIN'; 
    $provided_api_key = isset($_SERVER['HTTP_X_API_KEY']) ? $_SERVER['HTTP_X_API_KEY'] : '';

    if ($provided_api_key === $required_api_key) {
        $es_autenticado = true;
    } else {
        $es_autenticado = false;
    }
}

if (!$es_autenticado) {
    responder(false, "Acceso no autorizado.", [], 401); 
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, "Método no permitido.", [], 405); 
}

$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

$contacto_id = isset($data['id']) ? intval($data['id']) : 0;

$estado_leido = isset($data['leido']) ? intval($data['leido']) : 1; 

if ($contacto_id <= 0 || ($estado_leido !== 0 && $estado_leido !== 1)) {
    responder(false, "Datos de entrada inválidos (ID o estado).", [], 400); 
}

$sql = "UPDATE formularios_contacto SET leido = ? WHERE id = ?";
$stmt = $conn->prepare($sql);

$stmt->bind_param("ii", $estado_leido, $contacto_id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        $msg_estado = ($estado_leido === 1) ? "leído" : "no leído";
        responder(true, "Contacto marcado como $msg_estado correctamente.");
    } else {
      
        responder(false, "No se encontró el contacto o el estado ya estaba actualizado.", [], 404);
    }
} else {
    error_log("Error de actualización en DB: " . $stmt->error);
    responder(false, "Error interno del servidor al actualizar.", [], 500);
}

$stmt->close();
$conn->close();
?>