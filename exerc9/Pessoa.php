<?php

class Pessoa {
    private string $nome;
    private float $peso;
    private float $altura;

    public function __construct($nome, $peso, $altura) {
        $this->nome = $nome;
        $this->peso = $peso;
        $this->altura = $altura;
    }

    public function getResumo() {
        return "Pessoa: {$this->nome}";
    }

    public function calcularIMC() {
        return $this->peso / pow($this->altura, 2);
    }

    public function classificarIMC() {
        $imc = $this->calcularIMC();

        if ($imc < 18.5) {
            return "Abaixo do peso";
        } elseif ($imc < 25) {
            return "Peso normal";
        } elseif ($imc < 30) {
            return "Sobrepeso";
        } else {
            return "Obesidade";
        }
    }

    public function exibirDetalhes() {
        return "
        <ul class='resultado-lista'>
            <li>{$this->getResumo()}</li>
            <li>Peso: {$this->peso} kg</li>
            <li>Altura: " . number_format($this->altura, 2, ',', '.') . " m</li>
            <li>IMC: " . number_format($this->calcularIMC(), 2, ',', '.') . "</li>
            <li><strong>Classificação: {$this->classificarIMC()}</strong></li>
        </ul>
        ";
    }
}

?>