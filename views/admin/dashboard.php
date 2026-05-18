<?php
session_start();
if (!isset($_SESSION['admin_logado'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        h4 {
            color: black;
        }
        .sidebar {
            min-height: 100vh;
            background: #fff;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
        }
        .sidebar .nav-link {
            color: black;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 p-0 sidebar">
                <div class="py-4 text-center text-white">
                    <h4>Painel</h4>
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link py-2 px-4" href="#">Dashboard</a>
                    <a class="nav-link py-2 px-4" href="#">Clientes</a>
                    <a class="nav-link py-2 px-4" href="#">Agendamentos</a>
                    <a class="nav-link py-2 px-4" href="#">Emails</a>
                    <a class="nav-link py-2 px-4 text-danger" href="../../controllers/AuthController.php?action=logout">Sair</a>
                </nav>
            </div>
            
            <!-- Conteúdo principal -->
            <div class="col-md-9 col-lg-10 p-4">
                <h1>Bem-vindo, <?= htmlspecialchars($_SESSION['admin_nome']) ?>!</h1>
                <p class="lead">Esta é sua dashboard administrativa.</p>
                <hr>
                <div class="row mt-4">
                    <div class="col-md-4 mb-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <h5 class="card-title">Tutores</h5>
                                <p class="card-text display-6">0</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <h5 class="card-title">Agendamentos Hoje</h5>
                                <p class="card-text display-6">0</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card text-white bg-info">
                            <div class="card-body">
                                <h5 class="card-title">Pets</h5>
                                <p class="card-text display-6">0</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>