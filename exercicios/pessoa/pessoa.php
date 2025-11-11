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

    public function calcularIMC(): float {
        return $this->peso / ($this->altura * $this->altura);
    }

    public function classificarIMC(): string {
        $imc = $this->calcularIMC();
        
        if ($imc < 18.5) return "Abaixo do peso";
        elseif ($imc < 25) return "Peso normal";
        elseif ($imc < 30) return "Sobrepeso";
        elseif ($imc < 35) return "Obesidade Grau I";
        elseif ($imc < 40) return "Obesidade Grau II";
        else return "Obesidade Grau III";
    }

    public function exibirResultado(): string {
        $imc = $this->calcularIMC();
        $classificacao = $this->classificarIMC();
        $classeCSS = str_replace(' ', '-', strtolower($classificacao));

        return "
        <div class='resultado'>
            <h3>⚕️ Calculadora de IMC</h3>
            <p><strong>Nome:</strong> {$this->nome}</p>
            <p><strong>Peso:</strong> {$this->peso} kg</p>
            <p><strong>Altura:</strong> {$this->altura} m</p>
            <hr>
            <p><strong>IMC Calculado:</strong> " . number_format($imc, 1, ',', '.') . "</p>
            <p class='classificacao {$classeCSS}'><strong>Classificação:</strong> {$classificacao}</p>
        </div>
        ";
    }
}
?>