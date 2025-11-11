<?php require_once 'Pessoa.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de IMC</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        .classificacao {
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            margin: 10px 0;
            border-left: 4px solid;
        }
        
        .abaixo-do-peso {
            background: #e3f2fd;
            color: #1565c0;
            border-left-color: #1565c0;
        }
        
        .peso-normal {
            background: #e8f5e8;
            color: #2e7d32;
            border-left-color: #2e7d32;
        }
        
        .sobrepeso {
            background: #fff3e0;
            color: #ef6c00;
            border-left-color: #ef6c00;
        }
        
        .obesidade-grau-i {
            background: #ffebee;
            color: #c62828;
            border-left-color: #c62828;
        }
        
        .obesidade-grau-ii {
            background: #fce4ec;
            color: #ad1457;
            border-left-color: #ad1457;
        }
        
        .obesidade-grau-iii {
            background: #f3e5f5;
            color: #6a1b9a;
            border-left-color: #6a1b9a;
        }
        
        .tabela-imc {
            margin-top: 20px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
        
        .tabela-imc table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        .tabela-imc th, .tabela-imc td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .tabela-imc th {
            background: #667eea;
            color: white;
        }
        
        .tabela-imc tr.destaque {
            background: #fff3cd;
            font-weight: bold;
        }
        
        .tabela-imc tr:hover {
            background: #e9ecef;
        }
        
        .recomendacao {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #007bff;
        }
        
        .dados-pessoais {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .resultado-imc {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        
        .info-imc {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            font-size: 0.9em;
        }
        
        .altura-input {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .altura-input input {
            flex: 1;
        }
        
        .unidade {
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="exercicio-container">
        <a href="../../index.php" class="back-btn">← Voltar ao Menu</a>
        <h1>⚕️ Calculadora de IMC</h1>
        
        <div class="info-imc">
            💡 <strong>O que é IMC?</strong><br>
            IMC significa Índice de Massa Corporal. É uma medida internacional usada para calcular 
            se uma pessoa está no peso ideal. Desenvolvido pelo polímata Lambert Quételet no século XIX.
        </div>
        
        <form method="post" class="form-exercicio">
            <div class="form-group">
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required placeholder="Digite seu nome">
            </div>
            
            <div class="form-group">
                <label for="peso">Peso (kg):</label>
                <input type="number" id="peso" name="peso" step="0.1" min="1" max="300" required 
                       placeholder="Ex: 70.5">
            </div>
            
            <div class="form-group">
                <label for="altura">Altura (metros):</label>
                <div class="altura-input">
                    <input type="number" id="altura" name="altura" step="0.01" min="0.50" max="2.50" required 
                           placeholder="Ex: 1.75">
                    <span class="unidade">metros</span>
                </div>
                <small style="color: #666;">Dica: 1,75 m = 175 cm</small>
            </div>
            
            <button type="submit" class="btn">Calcular IMC</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nome = htmlspecialchars($_POST['nome']);
            $peso = (float)$_POST['peso'];
            $altura = (float)$_POST['altura'];
            
            // Validações
            $erros = [];
            
            if ($peso <= 0 || $peso > 300) {
                $erros[] = "Peso deve estar entre 1kg e 300kg";
            }
            
            if ($altura <= 0.50 || $altura > 2.50) {
                $erros[] = "Altura deve estar entre 0,50m e 2,50m";
            }
            
            if (count($erros) > 0) {
                echo "<div class='erro'><strong>Erros encontrados:</strong><ul>";
                foreach ($erros as $erro) {
                    echo "<li>{$erro}</li>";
                }
                echo "</ul></div>";
            } else {
                $pessoa = new Pessoa($nome, $peso, $altura);
                echo $pessoa->exibirResultado();
            }
        }
        ?>
        
        <div class="tabela-imc" style="margin-top: 30px;">
            <h4>📋 Como interpretar seu IMC?</h4>
            <p><strong>Abaixo do peso:</strong> IMC menor que 18,5 kg/m²</p>
            <p><strong>Peso normal:</strong> IMC entre 18,5 e 24,9 kg/m²</p>
            <p><strong>Sobrepeso:</strong> IMC entre 25 e 29,9 kg/m²</p>
            <p><strong>Obesidade Grau I:</strong> IMC entre 30 e 34,9 kg/m²</p>
            <p><strong>Obesidade Grau II:</strong> IMC entre 35 e 39,9 kg/m²</p>
            <p><strong>Obesidade Grau III:</strong> IMC maior que 40 kg/m²</p>
            
            <div style="margin-top: 15px; padding: 10px; background: #e7f3ff; border-radius: 5px;">
                <strong>⚠️ Aviso importante:</strong> O IMC é uma medida geral e não leva em conta 
                composição corporal, massa muscular ou distribuição de gordura. Consulte um 
                profissional de saúde para avaliação completa.
            </div>
        </div>
    </div>
</body>
</html>