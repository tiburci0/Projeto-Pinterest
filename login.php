<?php
session_start();
require_once('includes/conexao.php');  

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $senha = $_POST['senha'];

    $resultado = $conn->query("SELECT * FROM users WHERE email='$email'");
    if ($resultado->num_rows === 1) {
        $user = $resultado->fetch_assoc();
       if ($senha === $user['senha']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nome'] = $user['nome'];
            header("Location: painel/index.php");
            exit;
        } else {
            $erro = "Email ou Senha incorreta!";
        }
    } else {
        $erro = "Email não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link type="image/png" sizes="32x32" rel="icon" href="images/favicon.png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">  
<div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>

        <?php if(isset($erro)): ?>
            <p class="bg-red-100 text-red-700 p-2 rounded mb-4"><?php echo $erro ?></p>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <input type="email" name="email" placeholder="Email"
                class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>

            <input type="password" name="senha" placeholder="Senha"
                class="w-full p-3 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>

            <button type="submit" class="w-full bg-blue-600 text-white p-3 rounded hover:bg-blue-700 transition">
                Entrar
            </button>
        </form>

        <p class="mt-4 text-center text-gray-600">
            Não tem conta? <a href="registro.php" class="text-blue-600 hover:underline">Registrar</a>
        </p>
    </div>
</body>
</html>