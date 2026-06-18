<?php require_once 'ReservaHotel.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classe ReservaHotel</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Exercício 10 - Reserva de Hotel</h1>

    <p>Simule uma reserva e descubra o valor final da hospedagem.</p>

    <form method="post">

        <label>Nome do Hóspede:</label>
        <input type="text" name="hospede" required>

        <label>Número de Noites:</label>
        <input type="number" name="noites" min="1" required>

        <label>Tipo de Quarto:</label>
        <select name="quarto" required>
            <option value="">Selecione</option>
            <option value="simples">Simples</option>
            <option value="luxo">Luxo</option>
            <option value="suite">Suíte</option>
        </select>

        <button type="submit">Calcular Reserva</button>

    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $reserva = new ReservaHotel(
            $_POST['hospede'],
            (int) $_POST['noites'],
            $_POST['quarto']
        );

        echo "<div class='resultado'>";
        echo "<h2>Resultado</h2>";
        echo $reserva->exibirDetalhes();
        echo "</div>";
    }
    ?>

</div>

</body>
</html>