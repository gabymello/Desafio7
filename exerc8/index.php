<?php require_once 'CalculadoraFinanceira.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classe CalculadoraFinanceira</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Exercício 8 - Calculadora Financeira</h1>

    <p>Calcule parcelas, juros e o valor total de uma compra.</p>

    <form method="post">

        <label>Valor da Compra (R$):</label>
        <input type="number" name="valor" step="0.01" min="0.01" required>

        <label>Número de Parcelas:</label>
        <input type="number" name="parcelas" min="1" required>

        <label>Taxa de Juros Mensal (%):</label>
        <input type="number" name="juros" step="0.01" min="0" required>

        <button type="submit">Calcular</button>

    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $calculadora = new CalculadoraFinanceira(
            (float) $_POST['valor'],
            (int) $_POST['parcelas'],
            (float) $_POST['juros']
        );

        echo "<div class='resultado'>";
        echo "<h2>Resultado</h2>";
        echo $calculadora->exibirDetalhes();
        echo "</div>";
    }
    ?>

</div>

</body>
</html>