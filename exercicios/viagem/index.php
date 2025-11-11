<?php require_once 'Viagem.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planejamento de Viagem</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        .custo-viagem {
            font-size: 1.3em;
            font-weight: bold;
            color: #dc3545;
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #dc3545;
        }
        .info-veiculos {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <div class="exercicio-container">
        <a href="../../index.php" class="back-btn">← Voltar ao Menu</a>
        <h1>✈️ Planejamento de Viagem</h1>
        
        <div class="info-veiculos">
            🚗 <strong>Consumo Médio dos Veículos:</strong><br>
            Carro: 12 km/l | Moto: 30 km/l | Caminhão: 6 km/l | Ônibus: 8 km/l
        </div>
        
        <form method="post" class="form-exercicio">
            <div class="form-group">
                <label for="origem">Cidade de Origem:</label>
                <input type="text" id="origem" name="origem" required placeholder="Ex: São Paulo">
            </div>
            
            <div class="form-group">
                <label for="destino">Cidade de Destino:</label>
                <input type="text" id="destino" name="destino" required placeholder="Ex: Rio de Janeiro">
            </div>
            
            <div class="form-group">
                <label for="distancia">Distância (km):</label>
                <input type="number" id="distancia" name="distancia" step="0.1" min="1" required>
            </div>
            
            <div class="form-group">
                <label for="tempo">Tempo Estimado (horas):</label>
                <input type="number" id="tempo" name="tempo" step="0.1" min="0.1" required>
            </div>
            
            <div class="form-group">
                <label for="veiculo">Tipo de Veículo:</label>
                <select id="veiculo" name="veiculo" required>
                    <option value="carro">Carro</option>
                    <option value="moto">Moto</option>
                    <option value="caminhao">Caminhão</option>
                    <option value="onibus">Ônibus</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Calcular Viagem</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $viagem = new Viagem(
                htmlspecialchars($_POST['origem']),
                htmlspecialchars($_POST['destino']),
                (float)$_POST['distancia'],
                (float)$_POST['tempo'],
                $_POST['veiculo']
            );
            
            echo $viagem->exibirDetalhes();
        }
        ?>
    </div>
</body>
</html>