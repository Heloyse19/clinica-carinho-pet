<?php
if (!isset($tutores)) {
    header("Location: /clinica-vet/controllers/AgendamentoController.php?action=listar");
    exit;
}
$rootDir = realpath(__DIR__ . '/../../../');
require_once $rootDir . '/views/admin/layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Novo Agendamento</h1>
    <a href="/clinica-vet/controllers/AgendamentoController.php?action=listar" class="btn btn-secondary">Voltar</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (!empty($erros)): ?>
            <div class="alert alert-danger">
                <ul><li><?= implode('</li><li>', array_map('htmlspecialchars', $erros)) ?></li></ul>
            </div>
        <?php endif; ?>

        <form method="POST" id="agendamentoForm">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tutor_id" class="form-label">Tutor *</label>
                    <select class="form-select" id="tutor_id" name="tutor_id" required>
                        <option value="">Selecione</option>
                        <?php foreach ($tutores as $tutor): ?>
                            <option value="<?= $tutor['id'] ?>" <?= (isset($old['tutor_id']) && $old['tutor_id'] == $tutor['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tutor['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="pet_id" class="form-label">Pet *</label>
                    <select class="form-select" id="pet_id" name="pet_id" required>
                        <option value="">Primeiro selecione um tutor</option>
                        <?php if (!empty($pets)): ?>
                            <?php foreach ($pets as $pet): ?>
                                <option value="<?= $pet['id'] ?>"><?= htmlspecialchars($pet['nome']) ?></option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="tipo" class="form-label">Tipo de Atendimento *</label>
                    <select class="form-select" id="tipo" name="tipo" required>
                        <option value="">Selecione</option>
                        <option value="consulta" <?= (isset($old['tipo']) && $old['tipo'] == 'consulta') ? 'selected' : '' ?>>Consulta</option>
                        <option value="exame" <?= (isset($old['tipo']) && $old['tipo'] == 'exame') ? 'selected' : '' ?>>Exame</option>
                        <option value="cirurgia" <?= (isset($old['tipo']) && $old['tipo'] == 'cirurgia') ? 'selected' : '' ?>>Cirurgia</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="data_hora" class="form-label">Data e Hora *</label>
                    <input type="datetime-local" class="form-control" id="data_hora" name="data_hora" 
                           value="<?= htmlspecialchars($old['data_hora'] ?? '') ?>"
                           min="<?= date('Y-m-d\TH:i') ?>" required>
                </div>
                <div class="col-12 mb-3">
                    <label for="observacoes" class="form-label">Observações</label>
                    <textarea class="form-control" id="observacoes" name="observacoes" rows="3"><?= htmlspecialchars($old['observacoes'] ?? '') ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Salvar</button>
        </form>
    </div>
</div>

<script>
    document.getElementById('tutor_id').addEventListener('change', function() {
        const tutorId = this.value;
        const petSelect = document.getElementById('pet_id');
        if (!tutorId) {
            petSelect.innerHTML = '<option value="">Primeiro selecione um tutor</option>';
            return;
        }
        // Carrega os pets via fetch (API interna)
        fetch(`/clinica-vet/controllers/AgendamentoController.php?action=buscar_pets&tutor_id=${tutorId}`)
            .then(response => response.json())
            .then(data => {
                petSelect.innerHTML = '<option value="">Selecione um pet</option>';
                data.forEach(pet => {
                    const option = document.createElement('option');
                    option.value = pet.id;
                    option.textContent = pet.nome;
                    petSelect.appendChild(option);
                });
            })
            .catch(() => {
                petSelect.innerHTML = '<option value="">Erro ao carregar pets</option>';
            });
    });
</script>

<?php require_once $rootDir . '/views/admin/layout/footer.php'; ?>