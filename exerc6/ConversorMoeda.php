<?php

class ConversorMoeda {
    private float $valorReais;
    private string $moedaDestino;
    private float $cotacao;

    public function __construct($valorReais, $moedaDestino, $cotacao) {
        $this->valorReais = $valorReais;
        $this->moedaDestino = strtoupper($moedaDestino);
        $this->cotacao = $cotacao;
    }

    public function getResumo() {
        return "Conversão de R$ " .
            number_format($this->valorReais, 2, ',', '.') .
            " para {$this->moedaDestino}";
    }

    public function converter() {
        return $this->valorReais / $this->cotacao;
    }

    public function obterNomeMoeda() {
        switch ($this->moedaDestino) {
            case "USD":
                return "Dólar Americano";
            case "EUR":
                return "Euro";
            default:
                return "Moeda Inválida";
        }
    }

    public function obterSimbolo() {
        switch ($this->moedaDestino) {
            case "USD":
                return "US$";
            case "EUR":
                return "€";
            default:
                return "";
        }
    }

    public function exibirDetalhes() {
        return "
        <ul class='resultado-lista'>
            <li>{$this->getResumo()}</li>
            <li>Moeda escolhida: {$this->obterNomeMoeda()}</li>
            <li>Cotação utilizada: R$ " . number_format($this->cotacao, 2, ',', '.') . "</li>
            <li><strong>Valor convertido: {$this->obterSimbolo()} " .
            number_format($this->converter(), 2, ',', '.') .
            "</strong></li>
        </ul>
        ";
    }
}

?>