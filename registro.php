<?php
session_start();
require_once('includes/conexao.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $conn->real_escape_string($_POST['nome']);
    $email = $conn->real_escape_string($_POST['email']);
    $senha = $_POST['senha'];

    $verificar = $conn->query("SELECT id FROM users WHERE email='$email'");
    if ($verificar && $verificar->num_rows > 0) {
        $erro = "Email já cadastrado!";
    } else {
        $criar = $conn->query("INSERT INTO users (nome, email, senha) VALUES ('$nome', '$email', '$senha')");
        if($criar) {
            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['user_nome'] = $nome;
            header("Location: painel/index.php");
            exit;
        } else {
            $erro = "Erro ao cadastrar usuário: " . $conn->erro;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Registrar</title>
    <link type="image/png" sizes="32x32" rel="icon" href="images/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Criar Conta</h2>

        <?php if(isset($erro)): ?>
            <p class="bg-red-100 text-red-700 p-2 rounded mb-4"><?= $erro ?></p>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="text" name="nome" placeholder="Nome"
                class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>

            <input type="email" name="email" placeholder="Email"
                class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>

            <input type="password" name="senha" placeholder="Senha"
                class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>

            <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded hover:bg-blue-700 transition">
                Registrar
            </button>
        </form>

        <p class="mt-4 text-center text-gray-600">
            Já tem conta? <a href="login.php" class="text-blue-600 hover:underline">Login</a>
        </p>
    </div>
</body>
</html>