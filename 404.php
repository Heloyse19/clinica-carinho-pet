<?php

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página não encontrada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .error-container {
            text-align: center;
            padding: 2rem;
        }
        .error-image {
            max-width: 300px;
            margin-bottom: 2rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .error-code {
            font-size: 6rem;
            font-weight: bold;
            color: #a01fff;
            text-shadow: 2px 2px 10px rgba(160,31,255,0.2);
        }
        .error-message {
            font-size: 1.5rem;
            color: #6c757d;
            margin-bottom: 1.5rem;
        }
        .btn-home {
            background: linear-gradient(135deg, #8733ff, #a01fff);
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="error-container">
                    <div class="error-code">404</div>
                    <div class="error-message">Ops! Página não encontrada</div>
                    
                    <!-- Imagem de gatinho (use uma URL confiável ou local) -->
                    <img src="\clinica-vet\assets\img\gatinho404.jpg" alt="Gatinho triste" class="error-image" 
                         onerror="this.src='https://placekitten.com/400/300'">
                    
                    <p class="mb-4">Parece que você se perdeu no caminho. 
                    <br>O gatinho já foi avisado e vai te ajudar a voltar!</p>
                    
                    <a href="/clinica-vet/views/admin/login.php" class="btn-home">
                        <i class="bi bi-house-door"></i> Voltar para o Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>