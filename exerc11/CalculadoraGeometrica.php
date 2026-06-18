<?php

class CalculadoraGeometrica {
    private string $figura;
    private float $medida1;
    private float $medida2;

    public function __construct($figura, $medida1, $medida2 = 0) {
        $this->figura = strtolower($figura);
        $this->medida1 = $medida1;
        $this->medida2 = $medida2;
    }

    public function getResumo() {
        return "Figura selecionada: " . ucfirst($this->figura);
    }

    public function calcularArea() {
        switch ($this->figura) {

            case "quadrado":
                return pow($this->medida1, 2);

            case "retangulo":
                return $this->medida1 * $this->medida2;

            case "circulo":
                return pi() * pow($this->medida1, 2);

            default:
                return 0;
        }
    }

    public function obterDescricaoMedidas() {

        switch ($this->figura) {

            case "quadrado":
                return "Lado: {$this->medida1}";

            case "retangulo":
                return "Base: {$this->medida1} | Altura: {$this->medida2}";

            case "circulo":
                return "Raio: {$this->medida1}";

            default:
                return "";
        }
    }

    public function exibirDetalhes() {

        return "
        <ul class='resultado-lista'>
            <li>{$this->getResumo()}</li>
            <li>{$this->obterDescricaoMedidas()}</li>
            <li><strong>Área: " .
            number_format($this->calcularArea(), 2, ',', '.') .
            " unidades²</strong></li>
        </ul>
        ";
    }
}

?>