<?php
session_start();

require_once('../includes/conexao.php');

if (!isset($_SESSION['user_id'])) {
    die("Você precisa estar logado.");
}

$user = $_SESSION['user_id'];
$title = $_POST['title'];
$description = $_POST['description'];

if (!isset($_FILES['image'])) die("Nenhum arquivo enviado");

$image = $_FILES['image'];
if ($image['error'] !== 0) {
    die("Erro no upload: " . $image['error']);
}

$folder = "../uploads/";

$check = getimagesize($image['tmp_name']);
if ($check === false) die("Arquivo não é uma imagem válida.");


$extensao = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
$novoNome = uniqid() . "." . $extensao;

if (!move_uploaded_file($image['tmp_name'], $folder . $novoNome)) {
    die("Erro ao mover arquivo.");
}

$stmt = $conn->prepare("INSERT INTO posts(user_id, title, description, image_name) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $user, $title, $description, $novoNome);
if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    die("Erro ao gravar no banco: " . $stmt->error);
}
?>