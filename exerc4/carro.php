<?php

class Carro {
    private string $modelo;
    private string $combustivel;
    private float $tanque;
    private float $consumo;
    private float $kmRodados;

    public function __construct($modelo, $combustivel, $tanque, $consumo, $kmRodados) {
        $this->modelo = $modelo;
        $this->combustivel = strtolower($combustivel);
        $this->tanque = $tanque;
        $this->consumo = $consumo;
        $this->kmRodados = $kmRodados;
    }

    public function getResumo() {
        return "Modelo: {$this->modelo} | Combustível: " . ucfirst($this->combustivel);
    }

    public function calcularAutonomia() {
        return $this->tanque * $this->consumo;
    }

    public function obterPrecoCombustivel() {
        if ($this->combustivel === "etanol") {
            return 4.29;
        }

        return 6.19;
    }

    public function calcularCustoPorKm() {
        return $this->obterPrecoCombustivel() / $this->consumo;
    }

    public function verificarRevisao() {
        if ($this->kmRodados >= 10000) {
            return "Está na hora de fazer a revisão.";
        }

        return "Revisão ainda não necessária.";
    }

    public function exibirDetalhes() {
        return "
        <ul class='resultado-lista'>
            <li>{$this->getResumo()}</li>
            <li>Tanque cheio: {$this->tanque} litros</li>
            <li>Consumo: {$this->consumo} km/l</li>
            <li>Km rodados: " . number_format($this->kmRodados, 0, ',', '.') . " km</li>
            <li>Preço do combustível: R$ " . number_format($this->obterPrecoCombustivel(), 2, ',', '.') . "</li>
            <li>Autonomia: " . number_format($this->calcularAutonomia(), 2, ',', '.') . " km</li>
            <li>Custo por km: R$ " . number_format($this->calcularCustoPorKm(), 2, ',', '.') . "</li>
            <li><strong>{$this->verificarRevisao()}</strong></li>
        </ul>
        ";
    }
}

?>