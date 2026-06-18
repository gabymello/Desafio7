<?php require_once 'Produto.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classe Produto</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Exercício 5 - Classe Produto</h1>

    <p>Simule movimentações de estoque e consulte o valor total armazenado.</p>

    <form method="post">

        <label>Nome do Produto:</label>
        <input type="text" name="nome" required>

        <label>Quantidade em Estoque:</label>
        <input type="number" name="estoque" min="0" required>

        <label>Valor Unitário (R$):</label>
        <input type="number" name="valor" step="0.01" min="0.01" required>

        <label>Tipo de Movimentação:</label>
        <select name="movimentacao" required>
            <option value="">Selecione</option>
            <option value="entrada">Entrada</option>
            <option value="saida">Saída</option>
        </select>

        <label>Quantidade da Movimentação:</label>
        <input type="number" name="quantidade" min="1" required>

        <button type="submit">Processar</button>

    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $produto = new Produto(
            $_POST['nome'],
            (int) $_POST['estoque'],
            (float) $_POST['valor']
        );

        $movimentacao = $_POST['movimentacao'];
        $quantidade = (int) $_POST['quantidade'];

        $sucesso = true;

        if ($movimentacao === "entrada") {

            $produto->entradaEstoque($quantidade);

        } elseif ($movimentacao === "saida") {

            $sucesso = $produto->saidaEstoque($quantidade);
        }

        echo "<div class='resultado'>";
        echo "<h2>Resultado</h2>";
        echo $produto->exibirDetalhes(
            $movimentacao,
            $quantidade,
            $sucesso
        );
        echo "</div>";
    }
    ?>

</div>

</body>
</html>