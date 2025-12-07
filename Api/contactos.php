<?php

require_once 'config.php'; 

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

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responder(false, "Método no permitido.", [], 405); 
}

try {
    $sql = "SELECT id, nombre, correo_electronico, asunto, mensaje, categoria, leido, fecha_creacion 
            FROM formularios_contacto 
            ORDER BY fecha_creacion DESC";
    
    $result = $conn->query($sql);
    $contactos = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $row['leido'] = (bool)$row['leido']; 
            $contactos[] = $row;
        }
    }
    
    responder(true, "Lista de contactos obtenida exitosamente.", $contactos, 200);

} catch (Exception $e) {
    error_log("Error al obtener contactos: " . $e->getMessage());
    responder(false, "Error interno del servidor.", [], 500); 
}

$conn->close();
?>