<?php require_once 'CalculadoraGeometrica.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classe CalculadoraGeometrica</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Exercício 11 - Calculadora Geométrica</h1>

    <p>Escolha uma figura geométrica e calcule sua área.</p>

    <form method="post">

        <label>Figura:</label>
        <select name="figura" id="figura" required onchange="alterarCampos()">
            <option value="">Selecione</option>
            <option value="quadrado">Quadrado</option>
            <option value="retangulo">Retângulo</option>
            <option value="circulo">Círculo</option>
        </select>

        <div id="campo1">
            <label>Medida 1:</label>
            <input type="number" name="medida1" step="0.01" min="0.01" required>
        </div>

        <div id="campo2">
            <label>Medida 2:</label>
            <input type="number" name="medida2" step="0.01" min="0.01">
        </div>

        <button type="submit">Calcular Área</button>

    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $figura = $_POST['figura'];

        $calculadora = new CalculadoraGeometrica(
            $figura,
            (float) $_POST['medida1'],
            isset($_POST['medida2']) ? (float) $_POST['medida2'] : 0
        );

        echo "<div class='resultado'>";
        echo "<h2>Resultado</h2>";
        echo $calculadora->exibirDetalhes();
        echo "</div>";
    }
    ?>

</div>

<script>
function alterarCampos() {
    const figura = document.getElementById("figura").value;
    const campo2 = document.getElementById("campo2");

    if (figura === "retangulo") {
        campo2.style.display = "block";
    } else {
        campo2.style.display = "none";
    }
}

window.onload = alterarCampos;
</script>

</body>
</html>