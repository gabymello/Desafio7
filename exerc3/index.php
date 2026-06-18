<?php require_once 'Pedido.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classe Pedido</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Exercício 3 - Classe Pedido</h1>

    <p>Calcule descontos, impostos e valor final do pedido.</p>

    <form method="post">

        <label>Nome do Produto:</label>
        <input type="text" name="produto" required>

        <label>Quantidade:</label>
        <input type="number" name="quantidade" min="1" required>

        <label>Preço Unitário:</label>
        <input type="number" name="preco" step="0.01" min="0.01" required>

        <label>Tipo de Cliente:</label>
        <select name="cliente" required>
            <option value="">Selecione</option>
            <option value="normal">Normal</option>
            <option value="premium">Premium</option>
        </select>

        <button type="submit">Calcular Pedido</button>

    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $pedido = new Pedido(
            $_POST['produto'],
            (int) $_POST['quantidade'],
            (float) $_POST['preco'],
            $_POST['cliente']
        );

        echo "<div class='resultado'>";
        echo "<h2>Resultado</h2>";
        echo $pedido->exibirDetalhes();
        echo "</div>";
    }
    ?>

</div>

</body>
</html>