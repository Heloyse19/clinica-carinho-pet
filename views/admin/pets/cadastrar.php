<?php

$rootDir = realpath(__DIR__ . '/../../../');
require_once $rootDir . '/views/admin/layout/header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Novo Pet</h1>
    <a href="/clinica-vet/controllers/PetController.php?action=listar" class="btn btn-secondary">Voltar</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <?php if (!empty($erros)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($erros as $erro): ?>
                        <li><?= htmlspecialchars($erro) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="/clinica-vet/controllers/PetController.php?action=cadastrar" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tutor_id" class="form-label">Tutor *</label>
                    <select class="form-select" id="tutor_id" name="tutor_id" required>
                        <option value="">Selecione</option>
                        <?php foreach ($tutores as $tutor): ?>
                            <option value="<?= $tutor['id'] ?>" <?= (isset($_POST['tutor_id']) && $_POST['tutor_id'] == $tutor['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($tutor['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nome" class="form-label">Nome do Pet *</label>
                    <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="raca" class="form-label">Raça</label>
                    <input type="text" class="form-control" id="raca" name="raca" value="<?= htmlspecialchars($_POST['raca'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="peso" class="form-label">Peso (kg)</label>
                    <input type="number" step="0.01" class="form-control" id="peso" name="peso" value="<?= htmlspecialchars($_POST['peso'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="data_nascimento" class="form-label">Data de Nascimento</label>
                    <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" value="<?= htmlspecialchars($_POST['data_nascimento'] ?? '') ?>">
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Salvar</button>
        </form>
    </div>
</div>

<?php require_once $rootDir . '/views/admin/layout/footer.php'; ?>