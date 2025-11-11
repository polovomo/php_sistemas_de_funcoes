<?php require_once 'CalculadoraFinanceira.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Financeira</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        .juros-pagos {
            font-size: 1.2em;
            font-weight: bold;
            color: #dc3545;
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #dc3545;
        }
        .info-juros {
            background: #e7f3ff;
            padding: 12px;
            border-radius: 8px;
            margin: 10px 0;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="exercicio-container">
        <a href="../../index.php" class="back-btn">← Voltar ao Menu</a>
        <h1>💰 Calculadora Financeira</h1>
        
        <div class="info-juros">
            💡 <strong>Taxas de Referência:</strong> Cartão: 8-15% | Loja: 2-5% | Empréstimo: 1-3%
        </div>
        
        <form method="post" class="form-exercicio">
            <div class="form-group">
                <label for="valorCompra">Valor da Compra (R$):</label>
                <input type="number" id="valorCompra" name="valorCompra" step="0.01" min="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="parcelas">Número de Parcelas:</label>
                <input type="number" id="parcelas" name="parcelas" min="1" max="60" required>
            </div>
            
            <div class="form-group">
                <label for="jurosMensal">Taxa de Juros Mensal (%):</label>
                <input type="number" id="jurosMensal" name="jurosMensal" step="0.01" min="0" max="100" required>
            </div>
            
            <button type="submit" class="btn">Calcular Parcelamento</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $valorCompra = (float)$_POST['valorCompra'];
            $parcelas = (int)$_POST['parcelas'];
            $jurosMensal = (float)$_POST['jurosMensal'];
            
            if ($valorCompra <= 0) {
                echo "<div class='erro'>Erro: O valor da compra deve ser maior que zero.</div>";
            } elseif ($parcelas <= 0) {
                echo "<div class='erro'>Erro: O número de parcelas deve ser maior que zero.</div>";
            } else {
                $calculadora = new CalculadoraFinanceira($valorCompra, $parcelas, $jurosMensal);
                echo $calculadora->exibirDetalhes();
            }
        }
        ?>
    </div>
</body>
</html>