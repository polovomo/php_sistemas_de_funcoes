<?php
class Viagem {
    private string $origem;
    private string $destino;
    private float $distancia;
    private float $tempo;
    private string $veiculo;

    public function __construct($origem, $destino, $distancia, $tempo, $veiculo) {
        $this->origem = $origem;
        $this->destino = $destino;
        $this->distancia = $distancia;
        $this->tempo = $tempo;
        $this->veiculo = $veiculo;
    }

    public function calcularVelocidadeMedia(): float {
        return $this->distancia / $this->tempo;
    }

    public function calcularConsumo(): float {
        $consumoPorLitro = [
            'carro' => 12,
            'moto' => 30,
            'caminhao' => 6,
            'onibus' => 8
        ];
        return $this->distancia / $consumoPorLitro[$this->veiculo];
    }

    public function calcularCustoCombustivel(): float {
        $precoGasolina = 5.80;
        $consumo = $this->calcularConsumo();
        return $consumo * $precoGasolina;
    }

    public function exibirDetalhes(): string {
        $velocidade = $this->calcularVelocidadeMedia();
        $consumo = $this->calcularConsumo();
        $custo = $this->calcularCustoCombustivel();

        return "
        <div class='resultado'>
            <h3>✈️ Planejamento de Viagem</h3>
            <p><strong>Origem:</strong> {$this->origem}</p>
            <p><strong>Destino:</strong> {$this->destino}</p>
            <p><strong>Distância:</strong> " . number_format($this->distancia, 1, ',', '.') . " km</p>
            <p><strong>Tempo Estimado:</strong> " . number_format($this->tempo, 1, ',', '.') . " horas</p>
            <p><strong>Veículo:</strong> " . ucfirst($this->veiculo) . "</p>
            <hr>
            <p><strong>Velocidade Média:</strong> " . number_format($velocidade, 1, ',', '.') . " km/h</p>
            <p><strong>Consumo de Combustível:</strong> " . number_format($consumo, 1, ',', '.') . " litros</p>
            <p class='custo-viagem'><strong>Custo da Viagem:</strong> R$ " . number_format($custo, 2, ',', '.') . "</p>
        </div>
        ";
    }
}
?>