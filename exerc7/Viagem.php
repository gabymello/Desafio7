<?php

class Viagem {
    private string $origem;
    private string $destino;
    private float $distancia;
    private float $tempo;
    private string $veiculo;

    public function __construct($origem, $destino, $distancia, $tempo, $veiculo) {
        $this->origem = $origem;
        $this->destino = $destino;
        $this->distancia = $distancia;
        $this->tempo = $tempo;
        $this->veiculo = strtolower($veiculo);
    }

    public function getResumo() {
        return "Viagem de {$this->origem} para {$this->destino}";
    }

    public function obterConsumoVeiculo() {
        switch ($this->veiculo) {
            case "economico":
                return 15; // km/l

            case "sedan":
                return 12; // km/l

            case "suv":
                return 8; // km/l

            default:
                return 10;
        }
    }

    public function obterPrecoCombustivel() {
        return 6.19;
    }

    public function calcularVelocidadeMedia() {
        return $this->distancia / $this->tempo;
    }

    public function calcularConsumoEstimado() {
        return $this->distancia / $this->obterConsumoVeiculo();
    }

    public function calcularCustoViagem() {
        return $this->calcularConsumoEstimado() * $this->obterPrecoCombustivel();
    }

    public function exibirDetalhes() {
        return "
        <ul class='resultado-lista'>
            <li>{$this->getResumo()}</li>
            <li>Tipo de veículo: " . ucfirst($this->veiculo) . "</li>
            <li>Distância: " . number_format($this->distancia, 2, ',', '.') . " km</li>
            <li>Tempo estimado: " . number_format($this->tempo, 2, ',', '.') . " horas</li>
            <li>Consumo do veículo: {$this->obterConsumoVeiculo()} km/l</li>
            <li>Velocidade média: " . number_format($this->calcularVelocidadeMedia(), 2, ',', '.') . " km/h</li>
            <li>Combustível estimado: " . number_format($this->calcularConsumoEstimado(), 2, ',', '.') . " litros</li>
            <li><strong>Custo da viagem: R$ " . number_format($this->calcularCustoViagem(), 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}

?>