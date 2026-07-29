<?php
if (!isset($agendamentos)) {
    die("Acesso inválido.");
}
$rootDir = realpath(__DIR__ . '/../../../');
require_once $rootDir . '/views/admin/layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Agendamentos</h1>
    <a href="/clinica-vet/controllers/AgendamentoController.php?action=cadastrar" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> Novo Agendamento
    </a>
</div>

<?php if (isset($msg) && $msg): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php 
        if ($msg == 'sucesso_cadastro') echo "Agendamento realizado com sucesso!";
        elseif ($msg == 'sucesso_edicao') echo "Agendamento atualizado!";
        elseif ($msg == 'sucesso_exclusao') echo "Agendamento excluído!";
        elseif ($msg == 'erro_exclusao') echo "Erro ao excluir: " . htmlspecialchars($_GET['detalhe'] ?? '');
        elseif ($msg == 'erro_nao_encontrado') echo "Agendamento não encontrado.";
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
                        <th>Nº Atend.</th>
                        <th>Data/Hora</th>
                        <th>Tutor</th>
                        <th>Pet</th>
                        <th>Tipo</th>
                        <th>Status</th>
                        <th>Criado por</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($agendamentos)): ?>
                        <tr><td colspan="8" class="text-center">Nenhum agendamento encontrado.</td></tr>
                    <?php else: ?>
                        <?php foreach ($agendamentos as $ag): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($ag['numero_atendimento']) ?></strong></td>
                            <td><?= date('d/m/Y H:i', strtotime($ag['data_hora'])) ?></td>
                            <td><?= htmlspecialchars($ag['tutor_nome']) ?></td>
                            <td><?= htmlspecialchars($ag['pet_nome']) ?></td>
                            <td><?= ucfirst($ag['tipo']) ?></td>
                            <td>
                                <span class="badge bg-<?= 
                                    $ag['status'] == 'pendente' ? 'warning' : 
                                    ($ag['status'] == 'confirmado' ? 'success' : 
                                    ($ag['status'] == 'cancelado' ? 'danger' : 'secondary')) ?>">
                                    <?= ucfirst($ag['status']) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($ag['admin_nome']) ?></td>
                            <td>
                                <a href="/clinica-vet/controllers/AgendamentoController.php?action=editar&id=<?= $ag['id'] ?>" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="/clinica-vet/controllers/AgendamentoController.php?action=excluir&id=<?= $ag['id'] ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Tem certeza que deseja excluir este agendamento?')">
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