<?php

class ReservaHotel {
    private string $hospede;
    private int $noites;
    private string $tipoQuarto;

    public function __construct($hospede, $noites, $tipoQuarto) {
        $this->hospede = $hospede;
        $this->noites = $noites;
        $this->tipoQuarto = strtolower($tipoQuarto);
    }

    public function getResumo() {
        return "Hóspede: {$this->hospede}";
    }

    public function obterValorDiaria() {
        switch ($this->tipoQuarto) {
            case "simples":
                return 120;

            case "luxo":
                return 200;

            case "suite":
                return 350;

            default:
                return 0;
        }
    }

    public function calcularTotal() {
        return $this->obterValorDiaria() * $this->noites;
    }

    public function calcularDesconto() {
        if ($this->noites > 5) {
            return $this->calcularTotal() * 0.10;
        }

        return 0;
    }

    public function calcularValorFinal() {
        return $this->calcularTotal() - $this->calcularDesconto();
    }

    public function mensagemBoasVindas() {
        return "Seja bem-vindo(a), {$this->hospede}! Esperamos que tenha uma ótima estadia.";
    }

    public function exibirDetalhes() {
        return "
        <ul class='resultado-lista'>
            <li>{$this->mensagemBoasVindas()}</li>
            <li>Tipo de quarto: " . ucfirst($this->tipoQuarto) . "</li>
            <li>Número de noites: {$this->noites}</li>
            <li>Valor da diária: R$ " . number_format($this->obterValorDiaria(), 2, ',', '.') . "</li>
            <li>Total da hospedagem: R$ " . number_format($this->calcularTotal(), 2, ',', '.') . "</li>
            <li>Desconto: R$ " . number_format($this->calcularDesconto(), 2, ',', '.') . "</li>
            <li><strong>Valor Final: R$ " . number_format($this->calcularValorFinal(), 2, ',', '.') . "</strong></li>
        </ul>
        ";
    }
}

?>