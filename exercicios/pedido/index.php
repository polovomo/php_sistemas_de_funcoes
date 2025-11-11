<?php require_once 'Pedido.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido - Calculadora</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        .total-final {
            font-size: 1.3em;
            font-weight: bold;
            color: #28a745;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            border-left: 4px solid #28a745;
        }
        select {
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="exercicio-container">
        <a href="../../index.php" class="back-btn">← Voltar ao Menu</a>
        <h1>🛒 Calculadora de Pedidos</h1>
        
        <form method="post" class="form-exercicio">
            <div class="form-group">
                <label for="produto">Nome do Produto:</label>
                <input type="text" id="produto" name="produto" required>
            </div>
            
            <div class="form-group">
                <label for="quantidade">Quantidade:</label>
                <input type="number" id="quantidade" name="quantidade" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="preco">Preço Unitário (R$):</label>
                <input type="number" id="preco" name="preco" step="0.01" min="0.01" required>
            </div>
            
            <div class="form-group">
                <label for="tipoCliente">Tipo de Cliente:</label>
                <select id="tipoCliente" name="tipoCliente" required>
                    <option value="normal">Normal</option>
                    <option value="premium">Premium</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Calcular Pedido</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pedido = new Pedido(
                htmlspecialchars($_POST['produto']),
                (int)$_POST['quantidade'],
                (float)$_POST['preco'],
                $_POST['tipoCliente']
            );
            
            echo $pedido->exibirDetalhes();
        }
        ?>
    </div>
</body>
</html>
