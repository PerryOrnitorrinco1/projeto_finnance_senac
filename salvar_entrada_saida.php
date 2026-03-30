<?php
session_start();
require_once('../config/conexao.php');

if (!isset($_SESSION["usuario_id"])){
    exit("Sessão inválida");
}

$usuario_id = $_SESSION["usuario_id"];
$tipo_requisicao = $_POST['tipo']; 


if ($tipo_requisicao == 'entrada' || $tipo_requisicao == 'saida') {
    $descricao = $_POST['descricao'];
    $valor = $_POST['valor'];
    
    $tipo_banco = ($tipo_requisicao == 'entrada') ? 'Receita' : 'Despesa';

    $sql = "INSERT INTO Transacoes (usuario_id, descricao, valor, tipo) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isds", $usuario_id, $descricao, $valor, $tipo_banco);
} 


else if ($tipo_requisicao == 'meta') {
    $descricao = $_POST['descricao'];
    $valor_meta = $_POST['valor_meta'];
    $prazo = !empty($_POST['prazo']) ? $_POST['prazo'] : null;

    $sql = "INSERT INTO Meta (usuario_id, descricao, valor_meta, valor_atual, prazo) VALUES (?, ?, ?, 0, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isds", $usuario_id, $descricao, $valor_meta, $prazo);
}


if (isset($stmt) && $stmt->execute()) {
    echo "sucesso";
} else {
    echo "Erro: " . $conn->error;
}
?>