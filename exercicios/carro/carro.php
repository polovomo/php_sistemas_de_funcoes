<?php
class Carro {
    private string $modelo;
    private string $combustivel;
    private float $tanqueCheio;
    private float $consumo;
    private float $kmRodados;

    public function __construct($modelo, $combustivel, $tanqueCheio, $consumo, $kmRodados = 0) {
        $this->modelo = $modelo;
        $this->combustivel = $combustivel;
        $this->tanqueCheio = $tanqueCheio;
        $this->consumo = $consumo;
        $this->kmRodados = $kmRodados;
    }

    public function calcularAutonomia(): float {
        return $this->tanqueCheio * $this->consumo;
    }

    public function calcularCustoPorKm(): float {
        $precoCombustivel = $this->combustivel === 'etanol' ? 3.50 : 5.80;
        return $precoCombustivel / $this->consumo;
    }

    public function verificarRevisao(): string {
        if ($this->kmRodados >= 10000) {
            return "⚠️ Hora da revisão! ({$this->kmRodados} km rodados)";
        } else {
            $faltam = 10000 - $this->kmRodados;
            return "✅ OK - Faltam " . number_format($faltam, 0, ',', '.') . " km para a revisão";
        }
    }

    public function exibirDetalhes(): string {
        $autonomia = $this->calcularAutonomia();
        $custoKm = $this->calcularCustoPorKm();
        $revisao = $this->verificarRevisao();
        $precoCombustivel = $this->combustivel === 'etanol' ? 3.50 : 5.80;

        return "
        <div class='resultado'>
            <h3>Informações do Veículo</h3>
            <p><strong>Modelo:</strong> {$this->modelo}</p>
            <p><strong>Combustível:</strong> " . ucfirst($this->combustivel) . " (R$ " . number_format($precoCombustivel, 2, ',', '.') . ")</p>
            <p><strong>Tanque Cheio:</strong> {$this->tanqueCheio} litros</p>
            <p><strong>Consumo:</strong> {$this->consumo} km/l</p>
            <p><strong>KM Rodados:</strong> " . number_format($this->kmRodados, 0, ',', '.') . " km</p>
            <hr>
            <p><strong>Autonomia:</strong> " . number_format($autonomia, 1, ',', '.') . " km</p>
            <p><strong>Custo por KM:</strong> R$ " . number_format($custoKm, 2, ',', '.') . "</p>
            <p><strong>Status Revisão:</strong> {$revisao}</p>
        </div>
        ";
    }
}
?>