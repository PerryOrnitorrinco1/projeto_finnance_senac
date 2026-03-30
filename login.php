<?php
ob_start();
session_start();
require_once("../config/conexao.php");

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    
    $email = $_POST['email'];
    $senha = $_POST['senha'];

$sql = "SELECT * FROM usuarios WHERE email= ?";
$stmt = $conn->prepare($sql);
$stmt-> bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 1) {
    
    $usuario = $result->fetch_assoc();

    if (password_verify($senha, $usuario["senha"])) {

    $_SESSION['usuario_id'] = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    header("Location: painel.php");
    exit();
    }
  }
  $erro = "Email ou senha invalidos";
}
?>




<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/login.css">
    <title>Login</title>
</head>

<body>

    
        <div id="mensagens" class="mensagem <?php echo !empty($erro) ? 'erro' : ''; ?>">
        <?php echo $erro; ?>
        </div>

    <form class="box-login" id ="form-login" method="POST" action="login.php">
        <h1 class="titulo-login">Login</h1>

        <label class="lab-email" for="email">E-mail</label>
        <input class="email" type="email" id="email" name="email" placeholder="Digite seu e-mail" required>

        <label class="lab-senha" for="senha">Senha</label>
        <input class="senha" type="password" id="senha" name="senha" placeholder="Digite sua senha" required>

        <p class="text">Não possui uma conta?</p>
        <a class="link-cadastro" href="cadastro.php">Cadastre-se</a>

        <button class="botao-log" type="submit">Login</button>
    </form>

      <script src="../javascript/login.js"> </script>
</body>

</html>