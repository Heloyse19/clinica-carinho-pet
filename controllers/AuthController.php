<?php
session_start();
require_once '../config/database.php';

$action = $_GET['action'] ?? '';

if ($action === 'login') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $_SESSION['erro_login'] = "Preencha todos os campos.";
        header("Location: ../views/admin/login.php");
        exit;
    }

    $database = Database::getInstance();
    $db = $database->getConnection();

    $stmt = $db->prepare("SELECT id, nome, email, senha_hash FROM admins WHERE email = :email");
    $stmt->execute([':email' => $email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($senha, $admin['senha_hash'])) {
        $_SESSION['admin_logado'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nome'] = $admin['nome'];
        header("Location: ../views/admin/dashboard.php");
        exit;
    } else {
        $_SESSION['erro_login'] = "Email ou senha inválidos.";
        header("Location: ../views/admin/login.php");
        exit;
    }
}

if ($action === 'logout') {
    session_destroy();
    header("Location: ../views/admin/login.php");
    exit;
}