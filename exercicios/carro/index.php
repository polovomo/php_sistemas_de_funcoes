<?php require_once 'Carro.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carro - Autonomia</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
    <div class="exercicio-container">
        <a href="../../index.php" class="back-btn">← Voltar ao Menu</a>
        <h1>🚗 Calculadora de Autonomia</h1>
        
        <form method="post" class="form-exercicio">
            <div class="form-group">
                <label for="modelo">Modelo do Carro:</label>
                <input type="text" id="modelo" name="modelo" required>
            </div>
            
            <div class="form-group">
                <label for="combustivel">Tipo de Combustível:</label>
                <select id="combustivel" name="combustivel" required>
                    <option value="etanol">Etanol</option>
                    <option value="gasolina">Gasolina</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="tanque">Capacidade do Tanque (litros):</label>
                <input type="number" id="tanque" name="tanque" step="0.1" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="consumo">Consumo (km/l):</label>
                <input type="number" id="consumo" name="consumo" step="0.1" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="kmRodados">KM já Rodados:</label>
                <input type="number" id="kmRodados" name="kmRodados" min="0" value="0">
            </div>
            
            <button type="submit" class="btn">Calcular</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $carro = new Carro(
                htmlspecialchars($_POST['modelo']),
                $_POST['combustivel'],
                (float)$_POST['tanque'],
                (float)$_POST['consumo'],
                (float)$_POST['kmRodados']
            );
            
            echo $carro->exibirDetalhes();
        }
        ?>
    </div>
</body>
</html>