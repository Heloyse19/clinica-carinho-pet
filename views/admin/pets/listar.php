<?php
if (!isset($pets)) {
    die("Acesso inválido.");
}
$rootDir = realpath(__DIR__ . '/../../../');
require_once $rootDir . '/views/admin/layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Pets</h1>
    <a href="/clinica-vet/controllers/PetController.php?action=cadastrar" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Novo Pet
    </a>
</div>

<?php if (isset($msg) && $msg): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php 
        if ($msg == 'sucesso_cadastro') echo "Pet cadastrado com sucesso!";
        elseif ($msg == 'sucesso_edicao') echo "Pet atualizado com sucesso!";
        elseif ($msg == 'sucesso_exclusao') echo "Pet excluído com sucesso!";
        elseif ($msg == 'erro_exclusao') echo "Erro ao excluir: " . htmlspecialchars($_GET['detalhe'] ?? '');
        elseif ($msg == 'erro_nao_encontrado') echo "Pet não encontrado.";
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
                        <th>Raça</th>
                        <th>Peso (kg)</th>
                        <th>Data Nasc.</th>
                        <th>Tutor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pets)): ?>
                        <tr><td colspan="7" class="text-center">Nenhum pet cadastrado.</td></tr>
                    <?php else: ?>
                        <?php foreach ($pets as $pet): ?>
                        <tr>
                            <td><?= $pet['id'] ?></td>
                            <td><?= htmlspecialchars($pet['nome']) ?></td>
                            <td><?= htmlspecialchars($pet['raca']) ?></td>
                            <td><?= $pet['peso'] ? number_format($pet['peso'], 2) : '-' ?></td>
                            <td><?= $pet['data_nascimento'] ? date('d/m/Y', strtotime($pet['data_nascimento'])) : '-' ?></td>
                            <td><?= htmlspecialchars($pet['tutor_nome']) ?></td>
                            <td>
                                <a href="/clinica-vet/controllers/PetController.php?action=editar&id=<?= $pet['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="/clinica-vet/controllers/PetController.php?action=excluir&id=<?= $pet['id'] ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Tem certeza que deseja excluir este pet?')">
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