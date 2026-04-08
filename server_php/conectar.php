<?php
require_once 'db_config.php';

header("Content-Type: application/json; charset=utf-8");

if ($conn->connect_error) {
    echo json_encode([
        "status" => "error",
        "message" => "No conectado: " . $conn->connect_error
    ]);
} else {
    echo json_encode([
        "status" => "conectado",
        "base_datos" => $conn->db_name,
        "servidor" => $conn->server_info,
        "charset" => $conn->character_set_name()
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}

$conn->close();
?>
