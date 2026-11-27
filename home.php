<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['lg'] ?? '';
    $senha = $_POST['se'] ?? '';

    if ($login === 'joca' && $senha === '1234') {
        $_SESSION['logado'] = true;
        header('Location: menu.php');
        exit;
    }

    $erro = 'Login ou senha inválidos.';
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
    <h2>Bistrô Delícia - Acesso</h2>

    <?php if (isset($erro)): ?>
        <p class="erro"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <form method="post" action="home.php">
        <label for="lg">Login</label>
        <input type="text" id="lg" name="lg" required autocomplete="username">

        <label for="se">Senha</label>
        <input type="password" id="se" name="se" required autocomplete="current-password">

        <input type="submit" value="Acessar">
    </form>
</body>
</html>
