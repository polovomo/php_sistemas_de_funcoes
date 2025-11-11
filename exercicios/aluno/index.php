<?php require_once 'Aluno.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    padding: 20px;
}

.container {
    max-width: 600px;
    margin: 0 auto;
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

h1 {
    text-align: center;
    color: #333;
    margin-bottom: 30px;
    font-size: 2em;
}

.form-aluno {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

label {
    font-weight: bold;
    margin-bottom: 5px;
    color: #555;
}

input {
    padding: 12px;
    border: 2px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    transition: border-color 0.3s;
}

input:focus {
    outline: none;
    border-color: #667eea;
}

.btn {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 15px;
    border: none;
    border-radius: 5px;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    transition: transform 0.2s;
}

.btn:hover {
    transform: translateY(-2px);
}

.resultado {
    margin-top: 30px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 5px solid #667eea;
}

.resultado h3 {
    color: #333;
    margin-bottom: 15px;
}

.resultado p {
    margin: 8px 0;
    font-size: 16px;
}

.status {
    padding: 8px 12px;
    border-radius: 5px;
    font-weight: bold;
    display: inline-block;
}

.status.Aprovado {
    background: #d4edda;
    color: #155724;
}

.status.Recuperação {
    background: #fff3cd;
    color: #856404;
}

.status.Reprovado {
    background: #f8d7da;
    color: #721c24;
}

.erro {
    background: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 5px;
    margin-top: 20px;
    border-left: 5px solid #dc3545;
}

@media (max-width: 480px) {
    .container {
        padding: 20px;
        margin: 10px;
    }
    
    h1 {
        font-size: 1.5em;
    }
}
    </style>
</head>
<body>
    <div class="container">
        <h1>Sistema de Notas do Aluno</h1>
        
        <form method="post" class="form-aluno">
            <div class="form-group">
                <label for="nome">Nome do Aluno:</label>
                <input type="text" id="nome" name="nome" required>
            </div>
            
            <div class="form-group">
                <label for="disciplina">Disciplina:</label>
                <input type="text" id="disciplina" name="disciplina" required>
            </div>
            
            <div class="form-group">
                <label for="nota1">Nota 1:</label>
                <input type="number" id="nota1" name="nota1" step="0.1" min="0" max="10" required>
            </div>
            
            <div class="form-group">
                <label for="nota2">Nota 2:</label>
                <input type="number" id="nota2" name="nota2" step="0.1" min="0" max="10" required>
            </div>
            
            <div class="form-group">
                <label for="nota3">Nota 3:</label>
                <input type="number" id="nota3" name="nota3" step="0.1" min="0" max="10" required>
            </div>
            
            <button type="submit" class="btn">Calcular Média</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Validação básica
            $nome = htmlspecialchars($_POST['nome']);
            $disciplina = htmlspecialchars($_POST['disciplina']);
            $nota1 = (float)$_POST['nota1'];
            $nota2 = (float)$_POST['nota2'];
            $nota3 = (float)$_POST['nota3'];

            // Verificar se as notas estão dentro do intervalo válido
            if ($nota1 < 0 || $nota1 > 10 || $nota2 < 0 || $nota2 > 10 || $nota3 < 0 || $nota3 > 10) {
                echo "<div class='erro'>Erro: As notas devem estar entre 0 e 10.</div>";
            } else {
                $aluno = new Aluno($nome, $disciplina, $nota1, $nota2, $nota3);
                echo $aluno->exibirResultado();
            }
        }
        ?>
    </div>
</body>

</html>