<?php
require_once "conexao.php";

// Recebe os dados enviados pelo App Inventor
$email = trim($_REQUEST['email'] ?? '');
$senha = trim($_REQUEST['senha'] ?? '');

if (empty($email) || empty($senha)) {
    echo json_encode(["status" => "erro", "mensagem" => "Preencha e-mail e senha."]);
    exit;
}

// Busca o usuário pelo e-mail
$stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo json_encode(["status" => "erro", "mensagem" => "E-mail ou senha incorretos."]);
    $stmt->close();
    exit;
}

$stmt->bind_result($id, $nome, $senhaHash);
$stmt->fetch();

// Confere a senha digitada com a senha criptografada do banco
if (!password_verify($senha, $senhaHash)) {
    echo json_encode(["status" => "erro", "mensagem" => "E-mail ou senha incorretos."]);
    $stmt->close();
    exit;
}

echo json_encode([
    "status"   => "sucesso",
    "mensagem" => "Login realizado com sucesso!",
    "usuario"  => ["id" => $id, "nome" => $nome, "email" => $email],
]);

$stmt->close();
$conn->close();
