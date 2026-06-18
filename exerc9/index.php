<?php require_once 'Pessoa.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classe Pessoa</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Exercício 9 - Calculadora de IMC</h1>

    <p>Calcule seu IMC e descubra sua classificação.</p>

    <form method="post">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Peso (kg):</label>
        <input type="number" name="peso" step="0.01" min="1" required>

        <label>Altura (m):</label>
        <input type="number" name="altura" step="0.01" min="0.50" required>

        <button type="submit">Calcular IMC</button>

    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $pessoa = new Pessoa(
            $_POST['nome'],
            (float) $_POST['peso'],
            (float) $_POST['altura']
        );

        echo "<div class='resultado'>";
        echo "<h2>Resultado</h2>";
        echo $pessoa->exibirDetalhes();
        echo "</div>";
    }
    ?>

</div>

</body>
</html>