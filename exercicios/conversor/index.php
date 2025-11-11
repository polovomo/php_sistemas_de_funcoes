<?php require_once 'ConversorMoeda.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Moeda</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        .valor-convertido {
            font-size: 1.4em;
            font-weight: bold;
            color: #28a745;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
            text-align: center;
        }
        .cotacao-info {
            background: #e7f3ff;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            font-size: 0.9em;
            color: #0066cc;
        }
    </style>
</head>
<body>
    <div class="exercicio-container">
        <a href="../../index.php" class="back-btn">← Voltar ao Menu</a>
        <h1>💱 Conversor de Moedas</h1>
        
        <div class="cotacao-info">
            💡 <strong>Cotações de Referência:</strong> Dólar ≈ R$ 5,20 | Euro ≈ R$ 5,60
        </div>
        
        <form method="post" class="form-exercicio">
            <div class="form-group">
                <label for="valorReal">Valor em Reais (R$):</label>
                <input type="number" id="valorReal" name="valorReal" step="0.01" min="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="moedaDestino">Moeda para Conversão:</label>
                <select id="moedaDestino" name="moedaDestino" required>
                    <option value="USD">Dólar Americano (USD)</option>
                    <option value="EUR">Euro (EUR)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="cotacao">Cotação Atual (R$ por 1 unidade):</label>
                <input type="number" id="cotacao" name="cotacao" step="0.01" min="0.01" required 
                       placeholder="Ex: 5.20 para dólar">
            </div>
            
            <button type="submit" class="btn">Converter Moeda</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $valorReal = (float)$_POST['valorReal'];
            $moedaDestino = $_POST['moedaDestino'];
            $cotacao = (float)$_POST['cotacao'];
            
            // Validações
            if ($valorReal <= 0) {
                echo "<div class='erro'>Erro: O valor em reais deve ser maior que zero.</div>";
            } elseif ($cotacao <= 0) {
                echo "<div class='erro'>Erro: A cotação deve ser maior que zero.</div>";
            } else {
                $conversor = new ConversorMoeda($valorReal, $moedaDestino, $cotacao);
                echo $conversor->exibirResultado();
            }
        }
        ?>
    </div>
</body>
</html>