<?php

class Produto {
    private string $nome;
    private int $estoque;
    private float $valorUnitario;

    public function __construct($nome, $estoque, $valorUnitario) {
        $this->nome = $nome;
        $this->estoque = $estoque;
        $this->valorUnitario = $valorUnitario;
    }

    public function getResumo() {
        return "Produto: {$this->nome}";
    }

    public function entradaEstoque(int $quantidade) {
        $this->estoque += $quantidade;
    }

    public function saidaEstoque(int $quantidade) {
        if ($quantidade > $this->estoque) {
            return false;
        }

        $this->estoque -= $quantidade;
        return true;
    }

    public function calcularValorTotal() {
        return $this->estoque * $this->valorUnitario;
    }

    public function exibirDetalhes($movimentacao, $quantidadeMovimentada, $sucesso = true) {

        $mensagem = "";

        if ($movimentacao === "entrada") {
            $mensagem = "Entrada de {$quantidadeMovimentada} unidade(s) realizada.";
        } elseif ($movimentacao === "saida") {

            if ($sucesso) {
                $mensagem = "Saída de {$quantidadeMovimentada} unidade(s) realizada.";
            } else {
                $mensagem = "Não há estoque suficiente para esta saída.";
            }
        }

        return "
        <ul class='resultado-lista'>
            <li>{$this->getResumo()}</li>
            <li>Estoque Atual: {$this->estoque} unidade(s)</li>
            <li>Valor Unitário: R$ " . number_format($this->valorUnitario, 2, ',', '.') . "</li>
            <li>Valor Total em Estoque: R$ " . number_format($this->calcularValorTotal(), 2, ',', '.') . "</li>
            <li><strong>{$mensagem}</strong></li>
        </ul>
        ";
    }
}

?>