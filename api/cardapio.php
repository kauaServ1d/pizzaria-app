<?php
require_once "conexao.php";

// Lista os sabores disponíveis no cardápio
$result = $conn->query(
    "SELECT id, nome, descricao, preco FROM sabores WHERE disponivel = 1 ORDER BY nome"
);

$sabores = [];
while ($linha = $result->fetch_assoc()) {
    $linha['id']    = (int) $linha['id'];
    $linha['preco'] = (float) $linha['preco'];
    $sabores[] = $linha;
}

echo json_encode([
    "status"  => "sucesso",
    "sabores" => $sabores,
]);

$conn->close();
