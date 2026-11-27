<?php
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: home.php');
    exit;
}

$saida = shell_exec('./max_gorjeta.sh');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Mineração de Dados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Maior gorjeta</h2>
    <h1><?php echo htmlspecialchars($saida); ?></h1>

    <br>
    <a href="menu.php">Voltar ao Menu</a>
</body>
</html>
