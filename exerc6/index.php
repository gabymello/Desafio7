<?php require_once 'ConversorMoeda.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classe ConversorMoeda</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Exercício 6 - Conversor de Moedas</h1>

    <p>Converta valores em reais para dólar ou euro utilizando a cotação informada.</p>

    <form method="post">

        <label>Valor em Reais (R$):</label>
        <input type="number" name="valor" step="0.01" min="0.01" required>

        <label>Moeda de Destino:</label>
        <select name="moeda" required>
            <option value="">Selecione</option>
            <option value="USD">Dólar (USD)</option>
            <option value="EUR">Euro (EUR)</option>
        </select>

        <label>Cotação Atual:</label>
        <input type="number" name="cotacao" step="0.0001" min="0.0001" required>

        <button type="submit">Converter</button>

    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $conversor = new ConversorMoeda(
            (float) $_POST['valor'],
            $_POST['moeda'],
            (float) $_POST['cotacao']
        );

        echo "<div class='resultado'>";
        echo "<h2>Resultado</h2>";
        echo $conversor->exibirDetalhes();
        echo "</div>";
    }
    ?>

</div>

</body>
</html>