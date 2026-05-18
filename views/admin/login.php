<?php
session_start();
// Se já estiver logado, redireciona para dashboard
if (isset($_SESSION['admin_logado'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login adm - Carinho Pet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --azul-primario: #158dff;
            --azul-secundario: #4865ff;
            --roxo-claro: #8733ff;
            --roxo-vibrante: #a01fff;
        }
        body {
            background: linear-gradient(135deg, var(--azul-primario), var(--roxo-vibrante));
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .card-login {
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
            border: none;
        }
        .btn-primary {
            background-color: var(--azul-primario);
            border-color: var(--azul-primario);
        }
        .btn-primary:hover {
            background-color: var(--azul-secundario);
            border-color: var(--azul-secundario);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card card-login p-4">
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <img src="../../assets/img/logo.png" alt="Clínica Veterinária Pet" class="img-fluid" style="max-height: 100px;">
                        </div>
                        <h5 class="text-center text-muted mb-4">Acesso Administrativo</h5>
                        
                        <?php if (isset($_SESSION['erro_login'])): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($_SESSION['erro_login']); unset($_SESSION['erro_login']); ?></div>
                        <?php endif; ?>
                        
                        <form action="../../controllers/AuthController.php?action=login" method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="senha" class="form-label">Senha</label>
                                <input type="password" class="form-control" id="senha" name="senha" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2">Entrar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>