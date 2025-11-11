<?php
class CalculadoraFinanceira {
    private float $valorCompra;
    private int $parcelas;
    private float $jurosMensal;

    public function __construct($valorCompra, $parcelas, $jurosMensal) {
        $this->valorCompra = $valorCompra;
        $this->parcelas = $parcelas;
        $this->jurosMensal = $jurosMensal / 100; // Converte porcentagem para decimal
    }

    public function calcularParcela(): float {
        // Fórmula de parcelamento com juros compostos
        $juros = $this->jurosMensal;
        $n = $this->parcelas;
        
        if ($juros == 0) {
            return $this->valorCompra / $n;
        }
        
        $fator = pow(1 + $juros, $n);
        return $this->valorCompra * (($juros * $fator) / ($fator - 1));
    }

    public function calcularTotalPagar(): float {
        return $this->calcularParcela() * $this->parcelas;
    }

    public function calcularJurosPagos(): float {
        return $this->calcularTotalPagar() - $this->valorCompra;
    }

    public function exibirDetalhes(): string {
        $parcela = $this->calcularParcela();
        $total = $this->calcularTotalPagar();
        $juros = $this->calcularJurosPagos();

        return "
        <div class='resultado'>
            <h3>💰 Simulação de Parcelamento</h3>
            <p><strong>Valor da Compra:</strong> R$ " . number_format($this->valorCompra, 2, ',', '.') . "</p>
            <p><strong>Parcelas:</strong> {$this->parcelas}x</p>
            <p><strong>Juros Mensal:</strong> " . number_format($this->jurosMensal * 100, 2, ',', '.') . "%</p>
            <hr>
            <p><strong>Valor da Parcela:</strong> R$ " . number_format($parcela, 2, ',', '.') . "</p>
            <p><strong>Total a Pagar:</strong> R$ " . number_format($total, 2, ',', '.') . "</p>
            <p class='juros-pagos'><strong>Juros Pagos:</strong> R$ " . number_format($juros, 2, ',', '.') . "</p>
        </div>
        ";
    }
}
?>