<?php
header("Content-Type: application/json; charset=utf-8");

$db_host     = "localhost";
$db_name     = "corporat_COAC_APP_DB";
$db_user     = "corporat_coac_user";
$db_password = '{Iyb-ZoV!O@GE}2v';

$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

if ($conn->connect_error) {
    echo json_encode([
        "status"  => "error",
        "message" => "Error: " . $conn->connect_error
    ]);
    exit;
}

// Si llegamos aquí, conexión exitosa
echo json_encode([
    "status" => "✓ CONECTADO",
    "base_datos" => $conn->db_name,
    "servidor" => $conn->server_info,
    "charset" => $conn->character_set_name(),
    "usuario" => $db_user,
    "host" => $db_host
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

// Prueba de query
$result = $conn->query("SELECT COUNT(*) as tablas FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = '" . $conn->real_escape_string($db_name) . "'");
if ($result) {
    $row = $result->fetch_assoc();
    echo "\n\nTablas en la BD: " . $row['tablas'];
}

$conn->close();
?>
