<?php
$rootDir = realpath(__DIR__ . '/../../../'); 
require_once $rootDir . '/views/admin/layout/header.php';

if (!isset($tutores)) {
    die("Acesso inválido. Utilize o menu para navegar.");
    exit;
}

$rootDir = realpath(__DIR__ . '/../../../'); 
require_once $rootDir . '/views/admin/layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Clientes (Tutores)</h1>
    <a href="/clinica-vet/views/admin/tutores/cadastrar.php" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Novo Tutor
    </a>
</div>

<?php if (isset($msg) && $msg): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php 
        if ($msg == 'sucesso_cadastro') echo "Tutor cadastrado com sucesso!";
        elseif ($msg == 'sucesso_edicao') echo "Tutor atualizado com sucesso!";
        elseif ($msg == 'sucesso_exclusao') echo "Tutor excluído com sucesso!";
        elseif ($msg == 'erro_exclusao') echo "Erro ao excluir: " . htmlspecialchars($_GET['detalhe'] ?? '');
        elseif ($msg == 'erro_nao_encontrado') echo "Tutor não encontrado.";
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Telefone</th>
                        <th>Email</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tutores)): ?>
                        <tr><td colspan="6" class="text-center">Nenhum tutor cadastrado.</td></tr>
                    <?php else: ?>
                        <?php foreach ($tutores as $tutor): ?>
                        <tr>
                            <td><?= $tutor['id'] ?></td>
                            <td><?= htmlspecialchars($tutor['nome']) ?></td>
                            <td><?= htmlspecialchars($tutor['cpf']) ?></td>
                            <td><?= htmlspecialchars($tutor['telefone']) ?></td>
                            <td><?= htmlspecialchars($tutor['email']) ?></td>
                            <td>
                                <a href="/clinica-vet/controllers/TutorController.php?action=editar&id=<?= $tutor['id'] ?>" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="/clinica-vet/controllers/TutorController.php?action=excluir&id=<?= $tutor['id'] ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Tem certeza que deseja excluir este tutor?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once $rootDir . '/views/admin/layout/footer.php'; ?>