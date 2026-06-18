<?php

class Pedido {
    private string $produto;
    private int $quantidade;
    private float $precoUnitario;
    private string $tipoCliente;

    public function __construct($produto, $quantidade, $precoUnitario, $tipoCliente) {
        $this->produto = $produto;
        $this->quantidade = $quantidade;
        $this->precoUnitario = $precoUnitario;
        $this->tipoCliente = strtolower($tipoCliente);
    }

    public function getResumo() {
        return "Produto: {$this->produto} | Cliente: " . ucfirst($this->tipoCliente);
    }

    public function calcularTotalBruto() {
        return $this->quantidade * $this->precoUnitario;
    }

    public function calcularDesconto() {
        if ($this->tipoCliente === "premium") {
            return $this->calcularTotalBruto() * 0.10;
        }

        return 0;
    }

    public function calcularImposto() {
        return $this->calcularTotalBruto() * 0.08;
    }

    public function calcularTotalFinal() {
        return $this->calcularTotalBruto()
            - $this->calcularDesconto()
            + $this->calcularImposto();
    }

    public function exibirDetalhes() {
        return "
        <ul class='resultado-lista'>
            <li>{$this->getResumo()}</li>
            <li>Quantidade: {$this->quantidade}</li>
            <li>Preço Unitário: R$ " . number_format($this->precoUnitario, 2, ',', '.') . "</li>
            <li>Total Bruto: R$ " . number_format($this->calcularTotalBruto(), 2, ',', '.') . "</li>
            <li>Desconto: R$ " . number_format($this->calcularDesconto(), 2, ',', '.') . "</li>
            <li>Imposto (8%): R$ " . number_format($this->calcularImposto(), 2, ',', '.') . "</li>
            <li><strong>Total Final: R$ " . number_format($this->calcularTotalFinal(), 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}

?>