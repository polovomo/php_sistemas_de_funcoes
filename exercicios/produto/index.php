<?php require_once 'Produto.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Estoque</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        .total-estoque {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #007bff;
            font-size: 1.2em;
        }
        .movimentacao {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        .erro {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .sucesso {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="exercicio-container">
        <a href="../../index.php" class="back-btn">← Voltar ao Menu</a>
        <h1>📦 Controle de Estoque</h1>
        
        <!-- Formulário Principal -->
        <form method="post" class="form-exercicio">
            <div class="form-group">
                <label for="nome">Nome do Produto:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            
            <div class="form-group">
                <label for="quantidade">Quantidade Inicial:</label>
                <input type="number" id="quantidade" name="quantidade" min="0" required>
            </div>
            
            <div class="form-group">
                <label for="valorUnitario">Valor Unitário (R$):</label>
                <input type="number" id="valorUnitario" name="valorUnitario" step="0.01" min="0.01" required>
            </div>
            
            <button type="submit" name="criar" class="btn">Criar Produto</button>
        </form>

        <?php
        session_start();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (isset($_POST['criar'])) {
                // Criar novo produto
                $_SESSION['produto'] = new Produto(
                    htmlspecialchars($_POST['nome']),
                    (int)$_POST['quantidade'],
                    (float)$_POST['valorUnitario']
                );
                
                echo "<div class='sucesso'>Produto criado com sucesso!</div>";
                echo $_SESSION['produto']->exibirDetalhes();
                
            } elseif (isset($_POST['entrada']) && isset($_SESSION['produto'])) {
                // Entrada no estoque
                $quantidade = (int)$_POST['quantidade_mov'];
                $_SESSION['produto']->entradaEstoque($quantidade);
                echo "<div class='sucesso'>Entrada de {$quantidade} unidades realizada!</div>";
                echo $_SESSION['produto']->exibirDetalhes();
                
            } elseif (isset($_POST['saida']) && isset($_SESSION['produto'])) {
                // Saída do estoque
                $quantidade = (int)$_POST['quantidade_mov'];
                $sucesso = $_SESSION['produto']->saidaEstoque($quantidade);
                
                if ($sucesso) {
                    echo "<div class='sucesso'>Saída de {$quantidade} unidades realizada!</div>";
                } else {
                    echo "<div class='erro'>Erro: Quantidade insuficiente em estoque!</div>";
                }
                echo $_SESSION['produto']->exibirDetalhes();
            }
        }

        // Formulário de movimentação (só aparece se produto existir)
        if (isset($_SESSION['produto']) && $_SESSION['produto'] instanceof Produto) {
            echo "
            <div class='movimentacao'>
                <h4>Movimentação de Estoque</h4>
                <form method='post' style='display: flex; gap: 10px; align-items: end;'>
                    <div style='flex: 1;'>
                        <label for='quantidade_mov'>Quantidade:</label>
                        <input type='number' id='quantidade_mov' name='quantidade_mov' min='1' required>
                    </div>
                    <button type='submit' name='entrada' class='btn' style='background: #28a745;'>Entrada</button>
                    <button type='submit' name='saida' class='btn' style='background: #dc3545;'>Saída</button>
                </form>
            </div>
            ";
        }
        ?>
    </div>
</body>
</html>