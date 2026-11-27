<?php
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: home.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Média da Conta por Período</title>
    <link rel="stylesheet" href="style.css">
    <style>
        pre {
            background: white;
            padding: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            font-family: monospace;
            font-size: 1rem;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <h2>Análise: Período vs Valor Médio da Conta</h2>

    <?php

    $csv_entrada = "gorjeta.csv";

    echo "<h3>Processando base de dados: $csv_entrada</h3>";

    $cmd = "python3 analisa_periodo.py $csv_entrada";
    $saida = shell_exec($cmd);

    echo "<pre>" . htmlspecialchars($saida, ENT_QUOTES, 'UTF-8') . "</pre>";
    echo "<hr>";
    ?>

    <a href="menu.php">Voltar ao Menu</a>
</body>
</html>
