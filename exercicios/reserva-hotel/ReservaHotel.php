<?php
class ReservaHotel {
    private string $hospede;
    private int $noites;
    private string $tipoQuarto;
    private int $adultos;
    private int $criancas;

    public function __construct($hospede, $noites, $tipoQuarto, $adultos = 1, $criancas = 0) {
        $this->hospede = $hospede;
        $this->noites = $noites;
        $this->tipoQuarto = $tipoQuarto;
        $this->adultos = $adultos;
        $this->criancas = $criancas;
    }

    public function calcularDiaria(): float {
        $valores = [
            'simples' => 120,
            'luxo' => 200,
            'suite' => 350,
            'presidencial' => 600
        ];
        return $valores[$this->tipoQuarto];
    }

    public function calcularTaxas(): float {
        $taxa = 0;
        // Taxa por criança (R$ 30 por noite)
        $taxa += $this->criancas * 30 * $this->noites;
        // Taxa de serviço (5% do valor das diárias)
        $taxa += ($this->calcularDiaria() * $this->noites) * 0.05;
        return $taxa;
    }

    public function calcularDesconto(): float {
        $totalBase = $this->calcularDiaria() * $this->noites;
        
        if ($this->noites >= 10) {
            return $totalBase * 0.15; // 15% para 10+ noites
        } elseif ($this->noites >= 5) {
            return $totalBase * 0.10; // 10% para 5+ noites
        }
        return 0;
    }

    public function calcularTotal(): float {
        $diaria = $this->calcularDiaria();
        $totalBase = $diaria * $this->noites;
        $taxas = $this->calcularTaxas();
        $desconto = $this->calcularDesconto();
        
        return $totalBase + $taxas - $desconto;
    }

    public function getDescricaoQuarto(): string {
        $descricoes = [
            'simples' => 'Quarto Simples - 1 cama de casal, TV, Wi-Fi',
            'luxo' => 'Quarto Luxo - 1 cama de casal, varanda, frigobar, TV LED',
            'suite' => 'Suíte - Quarto + sala, hidromassagem, ar condicionado',
            'presidencial' => 'Suíte Presidencial - 2 quartos, sala de estar, jacuzzi'
        ];
        return $descricoes[$this->tipoQuarto];
    }

    public function exibirDetalhes(): string {
        $diaria = $this->calcularDiaria();
        $totalBase = $diaria * $this->noites;
        $taxas = $this->calcularTaxas();
        $desconto = $this->calcularDesconto();
        $totalFinal = $this->calcularTotal();
        $descricaoQuarto = $this->getDescricaoQuarto();

        $mensagemDesconto = "";
        if ($desconto > 0) {
            $percentual = $this->noites >= 10 ? '15%' : '10%';
            $mensagemDesconto = "<p class='desconto'><strong>🎁 Desconto ({$percentual}):</strong> -R$ " . number_format($desconto, 2, ',', '.') . "</p>";
        }

        return "
        <div class='resultado'>
            <h3>🏨 Reserva Confirmada!</h3>
            
            <div class='info-hospede'>
                <p><strong>Hóspede:</strong> {$this->hospede}</p>
                <p><strong>Noites:</strong> {$this->noites}</p>
                <p><strong>Hóspedes:</strong> {$this->adultos} adulto(s) + {$this->criancas} criança(s)</p>
            </div>

            <div class='info-quarto'>
                <p><strong>Tipo de Quarto:</strong> " . ucfirst($this->tipoQuarto) . "</p>
                <p><small>{$descricaoQuarto}</small></p>
            </div>

            <div class='detalhes-valores'>
                <p><strong>Valor da Diária:</strong> R$ " . number_format($diaria, 2, ',', '.') . "</p>
                <p><strong>Total Base ({$this->noites} noites):</strong> R$ " . number_format($totalBase, 2, ',', '.') . "</p>
                <p><strong>Taxas e Serviços:</strong> R$ " . number_format($taxas, 2, ',', '.') . "</p>
                {$mensagemDesconto}
                <p class='total-reserva'><strong>Total da Hospedagem:</strong> R$ " . number_format($totalFinal, 2, ',', '.') . "</p>
            </div>

            <div class='mensagem-boas-vindas'>
                <strong>🎉 Mensagem:</strong> Bem-vindo(a), {$this->hospede}! Sua estadia de {$this->noites} noites no quarto " . ucfirst($this->tipoQuarto) . " foi reservada com sucesso! Check-in a partir das 14h.
            </div>
        </div>
        ";
    }
}
?>