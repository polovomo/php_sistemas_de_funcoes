<?php require_once 'CalculadoraGeometrica.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Geométrica</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        .area-calculada {
            font-size: 1.3em;
            font-weight: bold;
            color: #28a745;
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
        }
        
        .perimetro-calculado {
            font-size: 1.2em;
            font-weight: bold;
            color: #007bff;
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
            margin-top: 10px;
        }
        
        .campos-dinamicos {
            display: none;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        
        .info-figura, .descricao-figura, .resultados-calculados {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        
        .info-geometria {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        
        .formulas-lista {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        
        .formula-item {
            background: white;
            padding: 10px;
            border-radius: 5px;
            border-left: 3px solid #667eea;
        }
    </style>
    <script>
        function mostrarCampos() {
            const figura = document.getElementById('figura').value;
            
            // Esconder todos os campos primeiro
            document.querySelectorAll('.campos-dinamicos').forEach(campo => {
                campo.style.display = 'none';
            });
            
            // Mostrar campos específicos
            document.getElementById('camposQuadrado').style.display = figura === 'quadrado' ? 'block' : 'none';
            document.getElementById('camposRetangulo').style.display = figura === 'retangulo' ? 'block' : 'none';
            document.getElementById('camposTriangulo').style.display = figura === 'triangulo' ? 'block' : 'none';
            document.getElementById('camposCirculo').style.display = figura === 'circulo' ? 'block' : 'none';
            document.getElementById('camposLosango').style.display = figura === 'losango' ? 'block' : 'none';
            document.getElementById('camposTrapezio').style.display = figura === 'trapezio' ? 'block' : 'none';
        }
    </script>
</head>
<body onload="mostrarCampos()">
    <div class="exercicio-container">
        <a href="../../index.php" class="back-btn">← Voltar ao Menu</a>
        <h1>📐 Calculadora Geométrica</h1>
        
        <div class="info-geometria">
            <h4>🔷 Figuras Geométricas Suportadas:</h4>
            <div class="formulas-lista">
                <div class="formula-item"><strong>Quadrado:</strong> A = L²</div>
                <div class="formula-item"><strong>Retângulo:</strong> A = b × h</div>
                <div class="formula-item"><strong>Triângulo:</strong> A = (b × h) ÷ 2</div>
                <div class="formula-item"><strong>Círculo:</strong> A = π × r²</div>
                <div class="formula-item"><strong>Losango:</strong> A = (D × d) ÷ 2</div>
                <div class="formula-item"><strong>Trapézio:</strong> A = [(B + b) × h] ÷ 2</div>
            </div>
        </div>
        
        <form method="post" class="form-exercicio">
            <div class="form-group">
                <label for="figura">Selecione a Figura Geométrica:</label>
                <select id="figura" name="figura" onchange="mostrarCampos()" required>
                    <option value="quadrado">Quadrado</option>
                    <option value="retangulo">Retângulo</option>
                    <option value="triangulo">Triângulo</option>
                    <option value="circulo">Círculo</option>
                    <option value="losango">Losango</option>
                    <option value="trapezio">Trapézio</option>
                </select>
            </div>

            <!-- Campos Dinâmicos -->
            <div id="camposQuadrado" class="campos-dinamicos">
                <div class="form-group">
                    <label for="lado">Lado do Quadrado:</label>
                    <input type="number" id="lado" name="medida1" step="0.1" min="0.1" required>
                </div>
            </div>

            <div id="camposRetangulo" class="campos-dinamicos">
                <div class="form-group">
                    <label for="baseRet">Base do Retângulo:</label>
                    <input type="number" id="baseRet" name="medida1" step="0.1" min="0.1" required>
                </div>
                <div class="form-group">
                    <label for="alturaRet">Altura do Retângulo:</label>
                    <input type="number" id="alturaRet" name="medida2" step="0.1" min="0.1" required>
                </div>
            </div>

            <div id="camposTriangulo" class="campos-dinamicos">
                <div class="form-group">
                    <label for="baseTri">Base do Triângulo:</label>
                    <input type="number" id="baseTri" name="medida1" step="0.1" min="0.1" required>
                </div>
                <div class="form-group">
                    <label for="alturaTri">Altura do Triângulo:</label>
                    <input type="number" id="alturaTri" name="medida2" step="0.1" min="0.1" required>
                </div>
                <div class="form-group">
                    <label for="lado3">Terceiro Lado (para perímetro):</label>
                    <input type="number" id="lado3" name="medida3" step="0.1" min="0.1" required>
                </div>
            </div>

            <div id="camposCirculo" class="campos-dinamicos">
                <div class="form-group">
                    <label for="raio">Raio do Círculo:</label>
                    <input type="number" id="raio" name="medida1" step="0.1" min="0.1" required>
                </div>
            </div>

            <div id="camposLosango" class="campos-dinamicos">
                <div class="form-group">
                    <label for="diagonalMaior">Diagonal Maior (D):</label>
                    <input type="number" id="diagonalMaior" name="medida1" step="0.1" min="0.1" required>
                </div>
                <div class="form-group">
                    <label for="diagonalMenor">Diagonal Menor (d):</label>
                    <input type="number" id="diagonalMenor" name="medida2" step="0.1" min="0.1" required>
                </div>
            </div>

            <div id="camposTrapezio" class="campos-dinamicos">
                <div class="form-group">
                    <label for="baseMaior">Base Maior (B):</label>
                    <input type="number" id="baseMaior" name="medida1" step="0.1" min="0.1" required>
                </div>
                <div class="form-group">
                    <label for="baseMenor">Base Menor (b):</label>
                    <input type="number" id="baseMenor" name="medida2" step="0.1" min="0.1" required>
                </div>
                <div class="form-group">
                    <label for="alturaTrap">Altura do Trapézio (h):</label>
                    <input type="number" id="alturaTrap" name="medida3" step="0.1" min="0.1" required>
                </div>
            </div>
            
            <button type="submit" class="btn">Calcular Área e Perímetro</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $figura = $_POST['figura'];
            $medida1 = (float)$_POST['medida1'];
            $medida2 = isset($_POST['medida2']) ? (float)$_POST['medida2'] : 0;
            $medida3 = isset($_POST['medida3']) ? (float)$_POST['medida3'] : 0;

            // Validações
            $erros = [];
            if ($medida1 <= 0) {
                $erros[] = "A primeira medida deve ser maior que zero";
            }
            if (in_array($figura, ['retangulo', 'triangulo', 'losango', 'trapezio']) && $medida2 <= 0) {
                $erros[] = "A segunda medida deve ser maior que zero";
            }
            if (in_array($figura, ['triangulo', 'trapezio']) && $medida3 <= 0) {
                $erros[] = "A terceira medida deve ser maior que zero";
            }

            if (count($erros) > 0) {
                echo "<div class='erro'><strong>Erros encontrados:</strong><ul>";
                foreach ($erros as $erro) {
                    echo "<li>{$erro}</li>";
                }
                echo "</ul></div>";
            } else {
                $calculadora = new CalculadoraGeometrica($figura, $medida1, $medida2, $medida3);
                echo $calculadora->exibirResultado();
            }
        }
        ?>
    </div>
</body>
</html> 