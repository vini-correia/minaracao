<?php
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: home.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>delícia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Bistrô Delícia</h2>

    <!-- Links atualizados apontando para as novas páginas -->
    <a href="cria_tabela.php">Visualizar Tabela de Dados (CSV)</a>
    <a href="maxgor.php">Consultar Maior Gorjeta</a>
    <a href="relatorio.php">Relatório Estatístico de Gorjetas</a>
    <a href="relatorio_py.php">Relatório Estatístico (Python/Pandas)</a>
    <a href="relatorio_periodo.php">Média da Conta por Período (Python/Pandas)</a>
    <!-- Link de saída posicionado no final -->
    <a href="sair.php" class="sair">Sair</a>
</body>
</html>
