<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "finnance";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("a conexao com o banco falhou: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>