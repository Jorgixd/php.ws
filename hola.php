<?php
/**
 * ACTIVIDAD 3.2 TAI - Web Service REST en PHP
 * Estudiante: Jorge
 */

// 1. Encabezados obligatorios para REST JSON
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *"); // Permite acceso desde cualquier origen
header("Access-Control-Allow-Methods: GET"); // Indica que solo aceptamos GET

// 2. Capturar parámetros (Opcional, hace el WS más dinámico)
// Si el usuario entra a hola.php?nombre=Jorge, capturamos ese valor.
$nombre_usuario = isset($_GET['nombre']) ? $_GET['nombre'] : "Mundo";

// 3. Verificar el método de solicitud
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    // 4. Estructura de datos (Array asociativo)
    $respuesta = [
        "status"   => "success",
        "code"     => 200,
        "data"     => [
            "mensaje"    => "¡Hola, $nombre_usuario!",
            "servicio"   => "WS REST PHP",
            "actividad"  => "3.2 TAI",
            "estudiante" => "Jorge"
        ],
        "server_info" => [
            "php_version" => phpversion(),
            "timestamp"   => date("Y-m-d H:i:s")
        ]
    ];

    // 5. Enviar respuesta exitosa
    http_response_code(200);
    echo json_encode($respuesta, JSON_PRETTY_PRINT);

} else {
    
    // 6. Manejo de error si usan POST, PUT, DELETE, etc.
    http_response_code(405); // Method Not Allowed
    echo json_encode([
        "status"  => "error",
        "code"    => 405,
        "message" => "Método no permitido. Use GET para este servicio."
    ], JSON_PRETTY_PRINT);
}
?>