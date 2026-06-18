<?php require_once 'Carro.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classe Carro</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Exercício 4 - Classe Carro</h1>

    <p>Calcule autonomia, custo por quilômetro e verifique a revisão do veículo.</p>

    <form method="post">

        <label>Modelo do Carro:</label>
        <input type="text" name="modelo" required>

        <label>Combustível:</label>
        <select name="combustivel" required>
            <option value="">Selecione</option>
            <option value="gasolina">Gasolina</option>
            <option value="etanol">Etanol</option>
        </select>

        <label>Tanque Cheio (litros):</label>
        <input type="number" name="tanque" step="0.01" min="0.1" required>

        <label>Consumo (km/l):</label>
        <input type="number" name="consumo" step="0.01" min="0.1" required>

        <label>Quilômetros Rodados:</label>
        <input type="number" name="km" min="0" required>

        <button type="submit">Calcular</button>

    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $carro = new Carro(
            $_POST['modelo'],
            $_POST['combustivel'],
            (float) $_POST['tanque'],
            (float) $_POST['consumo'],
            (float) $_POST['km']
        );

        echo "<div class='resultado'>";
        echo "<h2>Resultado</h2>";
        echo $carro->exibirDetalhes();
        echo "</div>";
    }
    ?>

</div>

</body>
</html>