<?php require_once 'Aluno.php'; ?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8">

<title>Cadastro Aluno</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2>Informações do Aluno</h2>

<form method="post">

<label>Nome:</label>

<input
type="text"
name="nome"
required>

<label>Disciplina:</label>

<input
type="text"
name="disciplina"
required>

<label>Nota 1:</label>

<input
type="number"
step="0.1"
name="n1"
required>

<label>Nota 2:</label>

<input
type="number"
step="0.1"
name="n2"
required>

<label>Nota 3:</label>

<input
type="number"
step="0.1"
name="n3"
required>

<button type="submit">
Calcular
</button>

</form>

<?php

if($_SERVER["REQUEST_METHOD"]=="POST"){

$aluno=
new Aluno(

$_POST["nome"],

$_POST["disciplina"],

(float)$_POST["n1"],

(float)$_POST["n2"],

(float)$_POST["n3"]

);

echo
"<div class='resultado'>";

echo
$aluno->exibirDetalhes();

echo
"</div>";

}

?>

</div>

</body>

</html>