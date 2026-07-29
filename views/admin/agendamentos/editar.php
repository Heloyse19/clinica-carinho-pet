<?php
if (!isset($agendamento) || !isset($tutores)) {
    header("Location: /clinica-vet/controllers/AgendamentoController.php?action=listar");
    exit;
}
$rootDir = realpath(__DIR__ . '/../../../');
require_once $rootDir . '/views/admin/layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Editar Agendamento #<?= htmlspecialchars($agendamento['numero_atendimento']) ?></h1>
    <a href="/clinica-vet/controllers/AgendamentoController.php?action=listar" class="btn btn-secondary">Voltar</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (!empty($erros)): ?>
            <div class="alert alert-danger"><ul><li><?= implode('</li><li>', array_map('htmlspecialchars', $erros)) ?></li></ul></div>
        <?php endif; ?>

        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tutor</label>
                    <select class="form-select" name="tutor_id" id="tutor_id" required>
                        <?php foreach ($tutores as $tutor): ?>
                            <option value="<?= $tutor['id'] ?>" <?= $tutor['id'] == $agendamento['tutor_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tutor['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Pet</label>
                    <select class="form-select" name="pet_id" id="pet_id" required>
                        <?php foreach ($pets as $pet): ?>
                            <option value="<?= $pet['id'] ?>" <?= $pet['id'] == $agendamento['pet_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($pet['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Tipo</label>
                    <select class="form-select" name="tipo" required>
                        <option value="consulta" <?= $agendamento['tipo'] == 'consulta' ? 'selected' : '' ?>>Consulta</option>
                        <option value="exame" <?= $agendamento['tipo'] == 'exame' ? 'selected' : '' ?>>Exame</option>
                        <option value="cirurgia" <?= $agendamento['tipo'] == 'cirurgia' ? 'selected' : '' ?>>Cirurgia</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Data/Hora</label>
                    <input type="datetime-local" class="form-control" name="data_hora" 
                           value="<?= date('Y-m-d\TH:i', strtotime($agendamento['data_hora'])) ?>" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status" required>
                        <option value="pendente" <?= $agendamento['status'] == 'pendente' ? 'selected' : '' ?>>Pendente</option>
                        <option value="confirmado" <?= $agendamento['status'] == 'confirmado' ? 'selected' : '' ?>>Confirmado</option>
                        <option value="cancelado" <?= $agendamento['status'] == 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                        <option value="concluido" <?= $agendamento['status'] == 'concluido' ? 'selected' : '' ?>>Concluído</option>
                    </select>
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Observações</label>
                    <textarea class="form-control" name="observacoes" rows="3"><?= htmlspecialchars($agendamento['observacoes']) ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Atualizar</button>
        </form>
    </div>
</div>

<script>
    document.getElementById('tutor_id').addEventListener('change', function() {
        const tutorId = this.value;
        const petSelect = document.getElementById('pet_id');
        fetch(`/clinica-vet/controllers/AgendamentoController.php?action=buscar_pets&tutor_id=${tutorId}`)
            .then(response => response.json())
            .then(data => {
                petSelect.innerHTML = '';
                data.forEach(pet => {
                    const option = document.createElement('option');
                    option.value = pet.id;
                    option.textContent = pet.nome;
                    if (pet.id == <?= $agendamento['pet_id'] ?>) option.selected = true;
                    petSelect.appendChild(option);
                });
            });
    });
</script>

<?php require_once $rootDir . '/views/admin/layout/footer.php'; ?>