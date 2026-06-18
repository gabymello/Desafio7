<?php require_once 'Viagem.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classe Viagem</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Exercício 7 - Classe Viagem</h1>

    <p>Planeje sua viagem e descubra velocidade média, consumo e custo estimado.</p>

    <form method="post">

        <label>Origem:</label>
        <input type="text" name="origem" required>

        <label>Destino:</label>
        <input type="text" name="destino" required>

        <label>Distância (km):</label>
        <input type="number" name="distancia" step="0.01" min="1" required>

        <label>Tempo Estimado (horas):</label>
        <input type="number" name="tempo" step="0.01" min="0.1" required>

        <label>Tipo de Veículo:</label>
        <select name="veiculo" required>
            <option value="">Selecione</option>
            <option value="economico">Econômico</option>
            <option value="sedan">Sedan</option>
            <option value="suv">SUV</option>
        </select>

        <button type="submit">Calcular Viagem</button>

    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $viagem = new Viagem(
            $_POST['origem'],
            $_POST['destino'],
            (float) $_POST['distancia'],
            (float) $_POST['tempo'],
            $_POST['veiculo']
        );

        echo "<div class='resultado'>";
        echo "<h2>Resultado</h2>";
        echo $viagem->exibirDetalhes();
        echo "</div>";
    }
    ?>

</div>

</body>
</html>