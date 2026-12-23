<?php
require_once "conexao.php";

// Registra um pedido.
// Parâmetros esperados (POST):
//   usuario_id       -> id do usuário logado
//   endereco         -> endereço de entrega
//   forma_pagamento  -> pix, cartao ou dinheiro
//   itens            -> JSON, ex.: [{"sabor_id":1,"quantidade":2}]

$usuarioId      = (int) ($_REQUEST['usuario_id'] ?? 0);
$endereco       = trim($_REQUEST['endereco'] ?? '');
$formaPagamento = trim($_REQUEST['forma_pagamento'] ?? 'pix');
$itensJson      = $_REQUEST['itens'] ?? '';

if ($usuarioId <= 0 || empty($endereco) || empty($itensJson)) {
    echo json_encode(["status" => "erro", "mensagem" => "Dados do pedido incompletos."]);
    exit;
}

if (!in_array($formaPagamento, ['pix', 'cartao', 'dinheiro'], true)) {
    echo json_encode(["status" => "erro", "mensagem" => "Forma de pagamento inválida."]);
    exit;
}

$itens = json_decode($itensJson, true);
if (!is_array($itens) || count($itens) === 0) {
    echo json_encode(["status" => "erro", "mensagem" => "O pedido precisa de pelo menos um item."]);
    exit;
}

// Confere cada sabor e calcula o total pelo preço do banco
// (nunca confia no preço enviado pelo aplicativo)
$total = 0.0;
$itensValidos = [];

$stmtSabor = $conn->prepare("SELECT preco FROM sabores WHERE id = ? AND disponivel = 1");
foreach ($itens as $item) {
    $saborId    = (int) ($item['sabor_id'] ?? 0);
    $quantidade = (int) ($item['quantidade'] ?? 0);

    if ($saborId <= 0 || $quantidade <= 0) {
        echo json_encode(["status" => "erro", "mensagem" => "Item do pedido inválido."]);
        exit;
    }

    $stmtSabor->bind_param("i", $saborId);
    $stmtSabor->execute();
    $stmtSabor->store_result();

    if ($stmtSabor->num_rows === 0) {
        echo json_encode(["status" => "erro", "mensagem" => "Sabor não encontrado ou indisponível."]);
        exit;
    }

    $stmtSabor->bind_result($preco);
    $stmtSabor->fetch();

    $total += $preco * $quantidade;
    $itensValidos[] = [
        "sabor_id"       => $saborId,
        "quantidade"     => $quantidade,
        "preco_unitario" => (float) $preco,
    ];
}
$stmtSabor->close();

// Salva o pedido e os itens dentro de uma transação:
// ou grava tudo, ou não grava nada.
$conn->begin_transaction();

try {
    $stmtPedido = $conn->prepare(
        "INSERT INTO pedidos (usuario_id, endereco, forma_pagamento, total) VALUES (?, ?, ?, ?)"
    );
    $stmtPedido->bind_param("issd", $usuarioId, $endereco, $formaPagamento, $total);
    $stmtPedido->execute();
    $pedidoId = $conn->insert_id;
    $stmtPedido->close();

    $stmtItem = $conn->prepare(
        "INSERT INTO itens_pedido (pedido_id, sabor_id, quantidade, preco_unitario)
         VALUES (?, ?, ?, ?)"
    );
    foreach ($itensValidos as $item) {
        $stmtItem->bind_param(
            "iiid",
            $pedidoId,
            $item['sabor_id'],
            $item['quantidade'],
            $item['preco_unitario']
        );
        $stmtItem->execute();
    }
    $stmtItem->close();

    $conn->commit();

    echo json_encode([
        "status"    => "sucesso",
        "mensagem"  => "Pedido registrado com sucesso!",
        "pedido_id" => $pedidoId,
        "total"     => round($total, 2),
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "erro", "mensagem" => "Erro ao registrar o pedido."]);
}

$conn->close();
