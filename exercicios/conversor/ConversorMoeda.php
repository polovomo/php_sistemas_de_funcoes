<?php
class ConversorMoeda {
    private float $valorReal;
    private string $moedaDestino;
    private float $cotacao;

    public function __construct($valorReal, $moedaDestino, $cotacao) {
        $this->valorReal = $valorReal;
        $this->moedaDestino = $moedaDestino;
        $this->cotacao = $cotacao;
    }

    public function converter(): float {
        return $this->valorReal / $this->cotacao;
    }

    public function getSimboloMoeda(): string {
        return $this->moedaDestino === 'USD' ? 'US$' : '€';
    }

    public function getNomeMoeda(): string {
        return $this->moedaDestino === 'USD' ? 'Dólar Americano' : 'Euro';
    }

    public function exibirResultado(): string {
        $valorConvertido = $this->converter();
        $simbolo = $this->getSimboloMoeda();
        $nomeMoeda = $this->getNomeMoeda();

        return "
        <div class='resultado'>
            <h3>Resultado da Conversão</h3>
            <p><strong>Valor em Reais:</strong> R$ " . number_format($this->valorReal, 2, ',', '.') . "</p>
            <p><strong>Moeda Destino:</strong> {$nomeMoeda} ({$this->moedaDestino})</p>
            <p><strong>Cotação:</strong> R$ " . number_format($this->cotacao, 2, ',', '.') . "</p>
            <hr>
            <p class='valor-convertido'><strong>Valor Convertido:</strong> {$simbolo} " . number_format($valorConvertido, 2, ',', '.') . "</p>
        </div>
        ";
    }
}
?>
