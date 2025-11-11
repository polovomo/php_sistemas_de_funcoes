<?php require_once 'ReservaHotel.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva de Hotel</title>
    <link rel="stylesheet" href="../../assets/style.css">
    <style>
        .total-reserva {
            font-size: 1.4em;
            font-weight: bold;
            color: #28a745;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
        }
        
        .desconto {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin: 5px 0;
        }
        
        .info-hospede, .info-quarto, .detalhes-valores {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 10px 0;
        }
        
        .mensagem-boas-vindas {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            border-left: 4px solid #007bff;
        }
        
        .info-quartos {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        
        .grupo-hospedes {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .preco-quarto {
            float: right;
            font-weight: bold;
            color: #28a745;
        }
        
        @media (max-width: 768px) {
            .grupo-hospedes {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="exercicio-container">
        <a href="../../index.php" class="back-btn">← Voltar ao Menu</a>
        <h1>🏨 Sistema de Reserva de Hotel</h1>
        
        <div class="info-quartos">
            <h4>💎 Tipos de Quarto Disponíveis:</h4>
            <p><strong>Simples:</strong> R$ 120/noite <span class="preco-quarto">💤</span></p>
            <p><strong>Luxo:</strong> R$ 200/noite <span class="preco-quarto">⭐</span></p>
            <p><strong>Suíte:</strong> R$ 350/noite <span class="preco-quarto">🏠</span></p>
            <p><strong>Presidencial:</strong> R$ 600/noite <span class="preco-quarto">👑</span></p>
            <p style="margin-top: 10px;"><strong>🎁 Descontos:</strong> 10% para 5+ noites | 15% para 10+ noites</p>
        </div>
        
        <form method="post" class="form-exercicio">
            <div class="form-group">
                <label for="hospede">Nome do Hóspede:</label>
                <input type="text" id="hospede" name="hospede" required placeholder="Digite seu nome completo">
            </div>
            
            <div class="form-group">
                <label for="noites">Número de Noites:</label>
                <input type="number" id="noites" name="noites" min="1" max="30" required>
            </div>
            
            <div class="form-group">
                <label for="tipoQuarto">Tipo de Quarto:</label>
                <select id="tipoQuarto" name="tipoQuarto" required>
                    <option value="simples">Quarto Simples - R$ 120/noite</option>
                    <option value="luxo">Quarto Luxo - R$ 200/noite</option>
                    <option value="suite">Suíte - R$ 350/noite</option>
                    <option value="presidencial">Suíte Presidencial - R$ 600/noite</option>
                </select>
            </div>
            
            <div class="grupo-hospedes">
                <div class="form-group">
                    <label for="adultos">Número de Adultos:</label>
                    <input type="number" id="adultos" name="adultos" min="1" max="4" value="1" required>
                </div>
                
                <div class="form-group">
                    <label for="criancas">Número de Crianças:</label>
                    <input type="number" id="criancas" name="criancas" min="0" max="4" value="0">
                </div>
            </div>
            
            <button type="submit" class="btn">Fazer Reserva</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $reserva = new ReservaHotel(
                htmlspecialchars($_POST['hospede']),
                (int)$_POST['noites'],
                $_POST['tipoQuarto'],
                (int)$_POST['adultos'],
                (int)$_POST['criancas']
            );
            
            echo $reserva->exibirDetalhes();
        }
        ?>
    </div>
</body>
</html>