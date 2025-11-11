<?php
class CalculadoraGeometrica {
    private string $figura;
    private float $medida1;
    private float $medida2;
    private float $medida3;

    public function __construct($figura, $medida1, $medida2 = 0, $medida3 = 0) {
        $this->figura = $figura;
        $this->medida1 = $medida1;
        $this->medida2 = $medida2;
        $this->medida3 = $medida3;
    }

    public function calcularArea(): float {
        switch ($this->figura) {
            case 'quadrado':
                return pow($this->medida1, 2);
                
            case 'retangulo':
                return $this->medida1 * $this->medida2;
                
            case 'triangulo':
                return ($this->medida1 * $this->medida2) / 2;
                
            case 'circulo':
                return M_PI * pow($this->medida1, 2);
                
            case 'losango':
                return ($this->medida1 * $this->medida2) / 2;
                
            case 'trapezio':
                return (($this->medida1 + $this->medida2) * $this->medida3) / 2;
                
            default:
                return 0;
        }
    }

    public function calcularPerimetro(): float {
        switch ($this->figura) {
            case 'quadrado':
                return 4 * $this->medida1;
                
            case 'retangulo':
                return 2 * ($this->medida1 + $this->medida2);
                
            case 'triangulo':
                return $this->medida1 + $this->medida2 + $this->medida3;
                
            case 'circulo':
                return 2 * M_PI * $this->medida1;
                
            case 'losango':
                return 4 * $this->medida1;
                
            default:
                return 0;
        }
    }

    public function getFormulaArea(): string {
        $formulas = [
            'quadrado' => 'A = L²',
            'retangulo' => 'A = b × h',
            'triangulo' => 'A = (b × h) ÷ 2',
            'circulo' => 'A = π × r²',
            'losango' => 'A = (D × d) ÷ 2',
            'trapezio' => 'A = [(B + b) × h] ÷ 2'
        ];
        return $formulas[$this->figura] ?? '';
    }

    public function getDescricaoFigura(): string {
        $descricoes = [
            'quadrado' => 'Figura com 4 lados iguais e 4 ângulos retos',
            'retangulo' => 'Figura com 4 lados, lados opostos iguais e 4 ângulos retos',
            'triangulo' => 'Figura com 3 lados e 3 ângulos',
            'circulo' => 'Figura com todos os pontos equidistantes do centro',
            'losango' => 'Figura com 4 lados iguais, ângulos opostos iguais',
            'trapezio' => 'Figura com 4 lados, sendo 2 paralelos'
        ];
        return $descricoes[$this->figura] ?? '';
    }

    public function exibirResultado(): string {
        $area = $this->calcularArea();
        $perimetro = $this->calcularPerimetro();
        $formula = $this->getFormulaArea();
        $descricao = $this->getDescricaoFigura();
        $nomeFigura = ucfirst($this->figura);

        // Montar detalhes das medidas
        $detalhesMedidas = "<p><strong>Figura:</strong> {$nomeFigura}</p>";
        
        switch ($this->figura) {
            case 'quadrado':
                $detalhesMedidas .= "<p><strong>Lado:</strong> {$this->medida1} unidades</p>";
                break;
            case 'retangulo':
                $detalhesMedidas .= "<p><strong>Base:</strong> {$this->medida1} unidades</p>";
                $detalhesMedidas .= "<p><strong>Altura:</strong> {$this->medida2} unidades</p>";
                break;
            case 'triangulo':
                $detalhesMedidas .= "<p><strong>Base:</strong> {$this->medida1} unidades</p>";
                $detalhesMedidas .= "<p><strong>Altura:</strong> {$this->medida2} unidades</p>";
                $detalhesMedidas .= "<p><strong>Lado 3:</strong> {$this->medida3} unidades</p>";
                break;
            case 'circulo':
                $detalhesMedidas .= "<p><strong>Raio:</strong> {$this->medida1} unidades</p>";
                break;
            case 'losango':
                $detalhesMedidas .= "<p><strong>Diagonal Maior (D):</strong> {$this->medida1} unidades</p>";
                $detalhesMedidas .= "<p><strong>Diagonal Menor (d):</strong> {$this->medida2} unidades</p>";
                break;
            case 'trapezio':
                $detalhesMedidas .= "<p><strong>Base Maior (B):</strong> {$this->medida1} unidades</p>";
                $detalhesMedidas .= "<p><strong>Base Menor (b):</strong> {$this->medida2} unidades</p>";
                $detalhesMedidas .= "<p><strong>Altura (h):</strong> {$this->medida3} unidades</p>";
                break;
        }

        return "
        <div class='resultado'>
            <h3>📐 Calculadora Geométrica</h3>
            
            <div class='info-figura'>
                {$detalhesMedidas}
            </div>

            <div class='descricao-figura'>
                <p><strong>📖 Descrição:</strong> {$descricao}</p>
                <p><strong>🧮 Fórmula da Área:</strong> {$formula}</p>
            </div>

            <div class='resultados-calculados'>
                <p class='area-calculada'><strong>Área Calculada:</strong> " . number_format($area, 2, ',', '.') . " unidades²</p>
                " . ($perimetro > 0 ? "<p class='perimetro-calculado'><strong>Perímetro Calculado:</strong> " . number_format($perimetro, 2, ',', '.') . " unidades</p>" : "") . "
            </div>
        </div>
        ";
    }
}
?>