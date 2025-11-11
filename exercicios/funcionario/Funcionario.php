<?php
class Funcionario {
    private string $nome;
    private string $cargo;
    private float $salarioBase;
    private int $cargaHoraria;
    private int $horasExtras;
    private float $bonus;
    private int $dependentes;

    public function __construct($nome, $cargo, $salarioBase, $cargaHoraria, $horasExtras = 0, $bonus = 0, $dependentes = 0) {
        $this->nome = $nome;
        $this->cargo = $cargo;
        $this->salarioBase = $salarioBase;
        $this->cargaHoraria = $cargaHoraria;
        $this->horasExtras = $horasExtras;
        $this->bonus = $bonus;
        $this->dependentes = $dependentes;
    }

    // Calcula o valor da hora normal
    public function calcularValorHora(): float {
        return $this->salarioBase / ($this->cargaHoraria * 4); // Considera 4 semanas no mês
    }

    // Calcula o valor das horas extras (150% da hora normal)
    public function calcularHorasExtras(): float {
        $valorHora = $this->calcularValorHora();
        return $valorHora * 1.5 * $this->horasExtras;
    }

    // Calcula o adicional por dependentes (R$ 100 por dependente)
    public function calcularAdicionalDependentes(): float {
        return $this->dependentes * 100;
    }

    // Calcula o INSS (tabela simplificada)
    public function calcularINSS(): float {
        $salarioBruto = $this->salarioBase + $this->calcularHorasExtras() + $this->calcularAdicionalDependentes();
        
        if ($salarioBruto <= 1320) return $salarioBruto * 0.075;
        elseif ($salarioBruto <= 2571.29) return $salarioBruto * 0.09;
        elseif ($salarioBruto <= 3856.94) return $salarioBruto * 0.12;
        elseif ($salarioBruto <= 7507.49) return $salarioBruto * 0.14;
        else return 7507.49 * 0.14; // Teto do INSS
    }

    // Calcula o IRRF (tabela simplificada)
    public function calcularIRRF(): float {
        $salarioBruto = $this->salarioBase + $this->calcularHorasExtras() + $this->calcularAdicionalDependentes();
        $inss = $this->calcularINSS();
        $baseCalculo = $salarioBruto - $inss - ($this->dependentes * 189.59); // Dedução por dependente
        
        if ($baseCalculo <= 1903.98) return 0;
        elseif ($baseCalculo <= 2826.65) return ($baseCalculo * 0.075) - 142.80;
        elseif ($baseCalculo <= 3751.05) return ($baseCalculo * 0.15) - 354.80;
        elseif ($baseCalculo <= 4664.68) return ($baseCalculo * 0.225) - 636.13;
        else return ($baseCalculo * 0.275) - 869.36;
    }

    // Calcula o salário bruto (base + extras + adicional dependentes)
    public function calcularSalarioBruto(): float {
        return $this->salarioBase + $this->calcularHorasExtras() + $this->calcularAdicionalDependentes();
    }

    // Calcula o salário líquido
    public function calcularSalarioLiquido(): float {
        $salarioBruto = $this->calcularSalarioBruto();
        $inss = $this->calcularINSS();
        $irrf = $this->calcularIRRF();
        $bonus = $this->bonus;
        
        return $salarioBruto - $inss - $irrf + $bonus;
    }

    // Gera um resumo completo do funcionário
    public function exibirContracheque(): string {
        $valorHora = $this->calcularValorHora();
        $horasExtrasValor = $this->calcularHorasExtras();
        $adicionalDependentes = $this->calcularAdicionalDependentes();
        $salarioBruto = $this->calcularSalarioBruto();
        $inss = $this->calcularINSS();
        $irrf = $this->calcularIRRF();
        $salarioLiquido = $this->calcularSalarioLiquido();

        return "
        <div class='contracheque'>
            <div class='cabecalho'>
                <h3>📋 Contracheque - {$this->nome}</h3>
                <p><strong>Cargo:</strong> {$this->cargo}</p>
            </div>

            <div class='detalhes-funcionario'>
                <h4>👤 Dados do Funcionário</h4>
                <p><strong>Nome:</strong> {$this->nome}</p>
                <p><strong>Cargo:</strong> {$this->cargo}</p>
                <p><strong>Carga Horária:</strong> {$this->cargaHoraria}h semanais</p>
                <p><strong>Dependentes:</strong> {$this->dependentes}</p>
            </div>

            <div class='proventos'>
                <h4>💰 Proventos</h4>
                <p><strong>Salário Base:</strong> R$ " . number_format($this->salarioBase, 2, ',', '.') . "</p>
                <p><strong>Valor da Hora:</strong> R$ " . number_format($valorHora, 2, ',', '.') . "</p>
                <p><strong>Horas Extras ({$this->horasExtras}h):</strong> R$ " . number_format($horasExtrasValor, 2, ',', '.') . "</p>
                <p><strong>Adicional Dependentes:</strong> R$ " . number_format($adicionalDependentes, 2, ',', '.') . "</p>
                <p><strong>Bônus/Prêmios:</strong> R$ " . number_format($this->bonus, 2, ',', '.') . "</p>
                <p class='total-proventos'><strong>Total de Proventos:</strong> R$ " . number_format($salarioBruto + $this->bonus, 2, ',', '.') . "</p>
            </div>

            <div class='descontos'>
                <h4>📉 Descontos</h4>
                <p><strong>INSS:</strong> R$ " . number_format($inss, 2, ',', '.') . "</p>
                <p><strong>IRRF:</strong> R$ " . number_format($irrf, 2, ',', '.') . "</p>
                <p class='total-descontos'><strong>Total de Descontos:</strong> R$ " . number_format($inss + $irrf, 2, ',', '.') . "</p>
            </div>

            <div class='resumo-final'>
                <h4>🏦 Resumo Final</h4>
                <p><strong>Salário Bruto:</strong> R$ " . number_format($salarioBruto, 2, ',', '.') . "</p>
                <p><strong>Total de Descontos:</strong> R$ " . number_format($inss + $irrf, 2, ',', '.') . "</p>
                <p><strong>Bônus/Prêmios:</strong> R$ " . number_format($this->bonus, 2, ',', '.') . "</p>
                <p class='salario-liquido'><strong>Salário Líquido:</strong> R$ " . number_format($salarioLiquido, 2, ',', '.') . "</p>
            </div>
        </div>
        ";
    }
}
?>