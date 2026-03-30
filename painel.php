<?php
session_start();
require_once("../config/conexao.php");

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
exit();
}

$usuario_id = $_SESSION['usuario_id'];

//entradas
$sql = "SELECT SUM(valor) as total FROM Transacoes WHERE usuario_id = '$usuario_id' AND tipo='Receita'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $entradas = $row['total'] ?? 0;

//saidas
$sql = "SELECT SUM(valor) as total FROM Transacoes WHERE usuario_id = '$usuario_id' AND tipo='Despesa'";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();
    $saidas = $row['total'] ?? 0;

$saldo = $entradas - $saidas;

?>


<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/painel.css">
    <title>Painel do Usuário</title>
</head>

<body>
    <div id="mensagens" class="mensagem"></div>

    <div class="painel-container">
        <aside class="menu">
            <h2 id="bem-vindo">Bem-vindo, <?php echo $_SESSION['usuario_nome']; ?></h2>

            <button onclick="mostrarSecao('inicio')">Início</button>
            <button onclick="mostrarSecao('entrada')">Cadastrar Transação</button>
            <button onclick="mostrarSecao('saida')">Cadastrar Saída</button>
            <button onclick="mostrarSecao('metas')">Criar Metas</button>
            <button onclick="mostrarSecao('consultar')">Consultar Finanças</button>

            <button class="logout" onclick="logout()">Sair</button>
        </aside>

        <main class="conteudo">
            <section id="inicio" class="secao ativa">
                <h1>Painel Financeiro</h1>
                <div class="cards">
                    <div class="card entrada">
                        <h3>Entradas</h3>
                        <p id="total-entradas">R$ <?php echo number_format($entradas,2, ",", ".") ?></p>
                    </div>
                    <div class="card saida">
                        <h3>Saídas</h3>
                        <p id="total-saidas">R$ <?php echo number_format($saidas,2, ",", ".") ?></p>
                    </div>
                    <div class="card saldo">
                        <h3>Saldo</h3>
                        <p id="saldo-total">R$ <?php echo number_format($saldo,2, ",", ".") ?></p>
                    </div>
                </div>
            </section>

            <section id="entrada" class="secao">
                <h1>Cadastrar Entrada</h1>
                
                <input type="text" id="desc-entrada" placeholder="Descrição" required>
                <input type="number" id="valor-entrada" step="0.01" placeholder="Valor" required> 
                
                <button onclick="salvarEntrada()">Salvar Entrada</button>
            </section>

            <section id="saida" class="secao">
                <h1>Cadastrar Saída</h1>
                
                 <input type="text" id="desc-saida" placeholder="Descrição" required>
                <input type="number" id="valor-saida" step="0.01" placeholder="Valor" required>

                <button onclick="salvarSaida()">Salvar Saída</button>
            </section>
                
            <section id="metas" class="secao">
                <h1>Criar Metas</h1>
                <input type="text" id="nome-meta" placeholder="Nome da meta" required>
                <input type="number" id="valor-meta" placeholder="Valor da meta" required>
                <input type="date" id="prazo-meta">
                <button onclick="salvarMeta()">Salvar Meta</button>
            </section>

            <section id="consultar" class="secao">

                <h3>Histórico de Entradas e Saídas</h3>
    <table border="1" style="width: 100%; border-collapse: collapse; margin-bottom: 30px; text-align: left;">
        <thead style="background-color: #f2f2f2;">
            <tr>
                <th style="padding: 10px;">Descrição</th>
                <th style="padding: 10px;">Valor</th>
                <th style="padding: 10px;">Tipo</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql_trans = "SELECT * FROM Transacoes WHERE usuario_id = '$usuario_id' ORDER BY id DESC LIMIT 5";
            $res_trans = $conn->query($sql_trans);

            while ($t = $res_trans->fetch_assoc()) {
                $cor = (in_array(strtolower($t['tipo']), ['receita', 'entrada'])) ? 'green' : 'red';
                echo "<tr>";
                echo "<td style='padding: 10px;'>{$t['descricao']}</td>";
                echo "<td style='padding: 10px; color: $cor; font-weight: bold;'>R$ " . number_format($t['valor'], 2, ',', '.') . "</td>";
                echo "<td style='padding: 10px;'>" . ucfirst($t['tipo']) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <h3>Acompanhamento de Metas</h3>
<table border="1" style="width: 100%; border-collapse: collapse; text-align: left;">
    <thead style="background-color: #f2f2f2;">
        <tr>
            <th style="padding: 10px;">Meta</th>
            <th style="padding: 10px;">Objetivo Final</th>
            <th style="padding: 10px;">Prazo</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql_metas = "SELECT * FROM Meta WHERE usuario_id = '$usuario_id'";
        $res_metas = $conn->query($sql_metas);

        if ($res_metas->num_rows > 0) {
            while ($m = $res_metas->fetch_assoc()) {
                
                // Formatação da data para o padrão brasileiro
                $data_formatada = ($m['prazo'] && $m['prazo'] != '0000-00-00') 
                    ? date('d/m/Y', strtotime($m['prazo'])) 
                    : 'Sem prazo';

                echo "<tr>";
                echo "<td style='padding: 10px;'>{$m['descricao']}</td>";
                echo "<td style='padding: 10px;'>R$ " . number_format($m['valor_meta'], 2, ',', '.') . "</td>";
                echo "<td style='padding: 10px;'>$data_formatada</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3' style='padding: 10px; text-align: center;'>Nenhuma meta cadastrada.</td></tr>";
        }
        ?>
    </tbody>
</table>
            </section>
        </main>
    </div>

    <script src="../javascript/painel.js"></script>
</body>

</html>