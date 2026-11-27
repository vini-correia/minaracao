<?php
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: home.php');
    exit;
}

$resultado_shell = shell_exec('./estatisticas.sh');
$dados_estatisticos = explode('|', trim($resultado_shell));

$soma = $dados_estatisticos[0] ?? '0';
$media = $dados_estatisticos[1] ?? '0';
$desvio = $dados_estatisticos[2] ?? '0';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Estatísticas de Gorjetas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Relatório Avançado - Bistrô Delícia</h2>
    <ul>
        <li><strong>Faturamento (Gorjetas):</strong> R$ <?php echo htmlspecialchars($soma); ?></li>
        <li><strong>Média por Gorjeta:</strong> R$ <?php echo htmlspecialchars($media); ?></li>
        <li><strong>Desvio Padrão:</strong> R$ <?php echo htmlspecialchars($desvio); ?></li>
    </ul>
    
    <a href="menu.php">Voltar ao Menu</a>
</body>
</html>
