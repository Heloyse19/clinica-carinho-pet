<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['admin_logado'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --azul-primario: #158dff;
            --azul-secundario: #4865ff;
            --roxo-claro: #8733ff;
            --roxo-vibrante: #a01fff;
        }
        body {
            background-color: #f4f6f9;
        }
        
        .topbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 10px 20px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            height: 70px;
        }
        
        .menu-toggle {
            background: none;
            border: none;
            font-size: 28px;
            color: var(--roxo-vibrante);
            cursor: pointer;
            margin-right: 15px;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: -280px;
            width: 280px;
            height: 100%;
            background: linear-gradient(135deg, var(--roxo-claro), var(--roxo-vibrante));
            color: white;
            transition: left 0.3s ease;
            z-index: 1040;
            padding-top: 70px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.2);
        }
        .sidebar.open {
            left: 0;
        }
        .sidebar .nav-link {
            color: white;
            padding: 12px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            transition: background 0.3s;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.2);
        }
        .sidebar .nav-link i {
            font-size: 1.2rem;
            width: 24px;
        }
        /* Overlay escuro quando menu aberto */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1035;
            display: none;
        }
        .overlay.show {
            display: block;
        }
        
        .content {
            margin-top: 100px;
            padding: 20px;
        }
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--roxo-claro);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            cursor: pointer;
        }
        .dropdown-menu-custom {
            position: absolute;
            right: 0;
            top: 50px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: none;
            z-index: 1050;
            min-width: 180px;
        }
        .dropdown-menu-custom a {
            display: block;
            padding: 10px 20px;
            color: #333;
            text-decoration: none;
        }
        .dropdown-menu-custom a:hover {
            background: #f0f0f0;
        }
    </style>
</head>
<body>

<!-- Cabeçalho -->
<div class="topbar">
    <div style="display: flex; align-items: center;">
        <button class="menu-toggle" id="menuToggle">
            <i class="bi bi-list"></i>
        </button>
        <img src="/clinica-vet/assets/img/Logo.png" alt="Logo" class="logo">
    </div>
    <div style="position: relative;">
        <div class="avatar" id="avatarBtn">
            <?= strtoupper(substr($_SESSION['admin_nome'], 0, 1)) ?>
        </div>
        <div class="dropdown-menu-custom" id="dropdownMenu">
            <a href="perfil.php"><i class="bi bi-person"></i> Meu Perfil</a>
        </div>
    </div>
</div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <nav class="nav flex-column">
        <a class="nav-link" href="/clinica-vet/views/admin/dashboard.php">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a class="nav-link" href="/clinica-vet/controllers/TutorController.php?action=listar">
            <i class="bi bi-people"></i> Clientes
        </a>
        <a class="nav-link" href="/clinica-vet/controllers/PetController.php?action=listar">
            <i class="bi bi-heart"></i> Pets
        </a>
        <a class="nav-link" href="/clinica-vet/controllers/AgendamentoController.php?action=listar">
            <i class="bi bi-calendar-event"></i> Agendamentos
        </a>
        <a class="nav-link" href="/clinica-vet/controllers/EmailController.php?action=listar">
            <i class="bi bi-envelope"></i> Gerenciar Emails
        </a>
        <a class="nav-link text-white" href="/clinica-vet/controllers/AuthController.php?action=logout">
        <i class="bi bi-box-arrow-right"></i> Sair
        </a>
    </nav>
</div>

<!-- Overlay -->
<div class="overlay" id="overlay"></div>

<div class="content">