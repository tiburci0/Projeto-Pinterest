<?php
$host = "localhost";
$user = "USUARIO";
$pass = "SENHA";
$db   = "BANCO_DE_DADOS";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}
?>
