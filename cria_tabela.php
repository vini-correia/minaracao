<?php
session_start();

if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: home.php');
    exit;
}

$csv_file = 'gorjeta.csv';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Tabela de Dados</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Dados do CSV</h2>

    <?php
    if (!file_exists($csv_file)) {
        echo "<p>Arquivo não encontrado!</p>";
    } else {
        echo '<table border="1">';
        $handle = fopen($csv_file, 'r');

        while (($data = fgetcsv($handle, 1000, ',')) !== FALSE) {
            echo '<tr>';
            foreach ($data as $cell) {
                echo '<td>' . htmlspecialchars($cell) . '</td>';
            }
            echo '</tr>';
        }
        fclose($handle);
        echo '</table>';
    }
    ?>

    <br>
    <a href="menu.php">Voltar ao Menu</a>
</body>
</html>

