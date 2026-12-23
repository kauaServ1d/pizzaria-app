<?php
// Conexão com o banco de dados MySQL.
// Os dados de acesso ficam em config.php (copie de config.example.php).

header("Content-Type: application/json; charset=UTF-8");

require_once __DIR__ . "/config.php";

$conn = new mysqli($host, $usuario, $senha, $banco);

if ($conn->connect_error) {
    echo json_encode(["status" => "erro", "mensagem" => "Falha na conexão com o banco"]);
    exit;
}

$conn->set_charset("utf8mb4");
