<?php
$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = $_POST['nome'];
    $cpf = str_replace(['.', '-'], '', $_POST['cpf']);
    if($erro == "" && (!ctype_digit($cpf) || strlen($cpf) != 11)) {
        $erro = "CPF invalido";
    }
    $data_nascimento = $_POST['data_nascimento'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $confirmarSenha = $_POST['confirmar_senha'];

require_once('../config/conexao.php');

if($senha !== $confirmarSenha) {
    $erro = "Senhas não coincidem";
} 

$dataAtual = date("Y-m-d");
$idade = date_diff(date_create($data_nascimento), date_create($dataAtual))->y;

if($idade <16) {
    $erro = "Você deve ter pelo menos 16 anos para se cadastrar";
}


$checkCpf = $conn->prepare("SELECT id FROM usuarios WHERE cpf = ?");
    $checkCpf->bind_param("s", $cpf);
    $checkCpf->execute();
    $resultCpf = $checkCpf->get_result();

    if ($resultCpf->num_rows > 0) {
        $erro = "CPF já cadastrado";
    }
    
    if($erro == "") {
    

    
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (nome, cpf, data_nascimento, email, senha) VALUES ('$nome', '$cpf', '$data_nascimento', '$email', '$senhaHash')";

if($conn->query($sql) === TRUE) {
    header("Location: login.php");
    exit();

}else{
    $erro = "Erro ao cadastrar: " . $conn->error;
    }
  }
}
?>






<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/Cadastro.css">
    <title>Cadastro</title>
</head>

<body>
    <?php if(!empty($erro)): ?>
        <div class="mensagem erro"><?php echo $erro; ?></div>
    <?php endif; ?>

    <div class="mensagem" style="display:none;"></div>
    
    <form class="box-cadastro" method="post">
        <h1 class="titulo-cadastro">Crie uma Conta</h1>

        <label class="lab-dados">Nome</label>
        <input class="input-dados" type="text" name="nome" value="<?php echo $_POST['nome'] ?? ''; ?>"
        placeholder="Digite seu nome completo" required>

        <label class="lab-dados">CPF</label>
        <input class="input-dados" type="text" name="cpf" value="<?php echo $_POST['cpf'] ?? ''; ?>" 
        placeholder="000.000.000-00" maxlength="14" required>

        <label class="lab-dados">Data de Nascimento</label>
        <input class="input-dados" type="date" name="data_nascimento" value="<?php echo $_POST['data_nascimento'] ?? ''; ?>" required>

        <label class="lab-dados">E-mail</label>
        <input class="input-dados" type="email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>" 
        placeholder="Informe seu e-mail" required>

        <label class="lab-dados">Senha</label>
        <input class="input-dados" type="password" name="senha"
            placeholder="Informe sua senha (mín. 8 caracteres)" required minlength="8">

        <!-- NOVO CAMPO -->
        <label class="lab-dados">Confirmar Senha</label>
        <input class="input-dados" type="password" name="confirmar_senha"
            placeholder="Confirme sua senha" required minlength="8">

        <p class="text">
            Já possui uma conta?
            <a class="link-login" href="login.php">Login</a>
        </p>

        <button class="botao-cadastro" type="submit">Crie sua conta</button>
    </form>

    <script src="../javascript/cadastro.js"></script>
</body>

</html>