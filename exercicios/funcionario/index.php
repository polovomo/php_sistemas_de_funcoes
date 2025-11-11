<?php require_once 'Funcionario.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Funcionários</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        .contracheque {
            border: 2px solid #ddd;
            border-radius: 10px;
            margin: 20px 0;
            overflow: hidden;
        }
        
        .cabecalho {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
            text-align: center;
        }
        
        .cabecalho h3 {
            margin: 0;
            font-size: 1.5em;
        }
        
        .detalhes-funcionario, .proventos, .descontos, .resumo-final {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        
        .detalhes-funcionario {
            background: #f8f9fa;
        }
        
        .proventos {
            background: #e8f5e8;
        }
        
        .descontos {
            background: #ffebee;
        }
        
        .resumo-final {
            background: #e3f2fd;
        }
        
        .total-proventos, .total-descontos {
            font-weight: bold;
            border-top: 2px solid #ccc;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .salario-liquido {
            font-size: 1.3em;
            font-weight: bold;
            color: #28a745;
            background: white;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
        }
        
        .info-salario {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        
        .grupo-campos {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        @media (max-width: 768px) {
            .grupo-campos {
                grid-template-columns: 1fr;
            }
        }
        
        h4 {
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 5px;
            border-bottom: 2px solid;
        }
        
        .detalhes-funcionario h4 { border-bottom-color: #667eea; }
        .proventos h4 { border-bottom-color: #28a745; }
        .descontos h4 { border-bottom-color: #dc3545; }
        .resumo-final h4 { border-bottom-color: #17a2b8; }
    </style>
</head>
<body>
    <div class="exercicio-container">
        <a href="../../index.php" class="back-btn">← Voltar ao Menu</a>
        <h1>💼 Sistema de Cálculo de Salário</h1>
        
        <div class="info-salario">
            <h4>💡 Informações sobre Cálculos:</h4>
            <p><strong>Horas Extras:</strong> Valor da hora normal × 1.5 (150%)</p>
            <p><strong>Dependentes:</strong> Adicional de R$ 100,00 por dependente</p>
            <p><strong>INSS:</strong> Calculado conforme tabela vigente (até 14%)</p>
            <p><strong>IRRF:</strong> Calculado com dedução de R$ 189,59 por dependente</p>
        </div>
        
        <form method="post" class="form-exercicio">
            <div class="grupo-campos">
                <div class="form-group">
                    <label for="nome">Nome Completo:</label>
                    <input type="text" id="nome" name="nome" required placeholder="Digite o nome completo">
                </div>
                
                <div class="form-group">
                    <label for="cargo">Cargo:</label>
                    <input type="text" id="cargo" name="cargo" required placeholder="Ex: Desenvolvedor, Analista">
                </div>
            </div>
            
            <div class="grupo-campos">
                <div class="form-group">
                    <label for="salarioBase">Salário Base (R$):</label>
                    <input type="number" id="salarioBase" name="salarioBase" step="0.01" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="cargaHoraria">Carga Horária Semanal (h):</label>
                    <input type="number" id="cargaHoraria" name="cargaHoraria" min="1" max="44" value="44" required>
                </div>
            </div>
            
            <div class="grupo-campos">
                <div class="form-group">
                    <label for="horasExtras">Horas Extras no Mês:</label>
                    <input type="number" id="horasExtras" name="horasExtras" min="0" value="0">
                </div>
                
                <div class="form-group">
                    <label for="bonus">Bônus/Prêmios (R$):</label>
                    <input type="number" id="bonus" name="bonus" step="0.01" min="0" value="0">
                </div>
            </div>
            
            <div class="grupo-campos">
                <div class="form-group">
                    <label for="dependentes">Número de Dependentes:</label>
                    <input type="number" id="dependentes" name="dependentes" min="0" max="10" value="0">
                </div>
                
                <div class="form-group">
                    <label style="color: transparent;">.</label>
                    <button type="submit" class="btn">Calcular Salário</button>
                </div>
            </div>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Validações
            $erros = [];
            
            if (empty($_POST['nome']) || strlen($_POST['nome']) < 3) {
                $erros[] = "Nome deve ter pelo menos 3 caracteres";
            }
            
            if ((float)$_POST['salarioBase'] <= 0) {
                $erros[] = "Salário base deve ser maior que zero";
            }
            
            if ((int)$_POST['cargaHoraria'] <= 0 || (int)$_POST['cargaHoraria'] > 44) {
                $erros[] = "Carga horária deve estar entre 1 e 44 horas";
            }
            
            if (count($erros) > 0) {
                echo "<div class='erro'><strong>Erros encontrados:</strong><ul>";
                foreach ($erros as $erro) {
                    echo "<li>{$erro}</li>";
                }
                echo "</ul></div>";
            } else {
                $funcionario = new Funcionario(
                    htmlspecialchars($_POST['nome']),
                    htmlspecialchars($_POST['cargo']),
                    (float)$_POST['salarioBase'],
                    (int)$_POST['cargaHoraria'],
                    (int)$_POST['horasExtras'],
                    (float)$_POST['bonus'],
                    (int)$_POST['dependentes']
                );
                
                echo $funcionario->exibirContracheque();
            }
        }
        ?>
        
        <div class="info-salario">
            <h4>📊 Legenda dos Cálculos:</h4>
            <p><strong>Valor da Hora:</strong> Salário Base ÷ (Carga Horária × 4 semanas)</p>
            <p><strong>Horas Extras:</strong> Valor Hora × 1.5 × Quantidade de Horas</p>
            <p><strong>Salário Bruto:</strong> Base + Horas Extras + Adicional Dependentes</p>
            <p><strong>Salário Líquido:</strong> Bruto - INSS - IRRF + Bônus</p>
        </div>
    </div>
</body>
</html>