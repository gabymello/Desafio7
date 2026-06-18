<?php

class CalculadoraFinanceira {
    private float $valorCompra;
    private int $parcelas;
    private float $taxaJuros;

    public function __construct($valorCompra, $parcelas, $taxaJuros) {
        $this->valorCompra = $valorCompra;
        $this->parcelas = $parcelas;
        $this->taxaJuros = $taxaJuros / 100; // converte para decimal
    }

    public function getResumo() {
        return "Compra de R$ " .
            number_format($this->valorCompra, 2, ',', '.') .
            " em {$this->parcelas} parcela(s)";
    }

    public function calcularTotalPagar() {
        return $this->valorCompra * pow((1 + $this->taxaJuros), $this->parcelas);
    }

    public function calcularValorParcela() {
        return $this->calcularTotalPagar() / $this->parcelas;
    }

    public function calcularJurosPagos() {
        return $this->calcularTotalPagar() - $this->valorCompra;
    }

    public function exibirDetalhes() {
        return "
        <ul class='resultado-lista'>
            <li>{$this->getResumo()}</li>
            <li>Taxa de juros: " . number_format($this->taxaJuros * 100, 2, ',', '.') . "% ao mês</li>
            <li>Valor de cada parcela: R$ " . number_format($this->calcularValorParcela(), 2, ',', '.') . "</li>
            <li>Total a pagar: R$ " . number_format($this->calcularTotalPagar(), 2, ',', '.') . "</li>
            <li><strong>Juros pagos: R$ " . number_format($this->calcularJurosPagos(), 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}

?>