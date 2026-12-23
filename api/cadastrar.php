<?php
require_once "conexao.php";

// Recebe os dados enviados pelo App Inventor
$nome  = trim($_REQUEST['nome'] ?? '');
$email = trim($_REQUEST['email'] ?? '');
$senha = trim($_REQUEST['senha'] ?? '');

// Verifica se algum campo veio vazio
if (empty($nome) || empty($email) || empty($senha)) {
    echo json_encode(["status" => "erro", "mensagem" => "Preencha todos os campos."]);
    exit;
}

// Valida o formato do e-mail
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["status" => "erro", "mensagem" => "E-mail inválido."]);
    exit;
}

// Exige uma senha com tamanho mínimo
if (strlen($senha) < 6) {
    echo json_encode(["status" => "erro", "mensagem" => "A senha deve ter pelo menos 6 caracteres."]);
    exit;
}

// Verifica se o e-mail já está cadastrado
$check = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode(["status" => "erro", "mensagem" => "Este e-mail já está cadastrado."]);
    $check->close();
    exit;
}
$check->close();

// Criptografa a senha antes de salvar
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

// Insere o novo usuário no banco
$stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nome, $email, $senhaHash);

if ($stmt->execute()) {
    echo json_encode(["status" => "sucesso", "mensagem" => "Cadastro realizado com sucesso!"]);
} else {
    echo json_encode(["status" => "erro", "mensagem" => "Erro ao cadastrar usuário."]);
}

$stmt->close();
$conn->close();
