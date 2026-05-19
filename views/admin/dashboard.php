<?php
require_once 'layout/header.php';
?>

<h1 class="mb-4">Bem-vindo, <?= htmlspecialchars($_SESSION['admin_nome']) ?>!</h1>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <h5 class="card-title">Total de Tutores</h5>
                <p class="card-text display-4" id="totalTutores">0</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <h5 class="card-title">Total de Pets</h5>
                <p class="card-text display-4" id="totalPets">0</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <h5 class="card-title">Agendamentos Hoje</h5>
                <p class="card-text display-4" id="agendamentosHoje">0</p>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('totalTutores').innerText = '0';
    document.getElementById('totalPets').innerText = '0';
    document.getElementById('agendamentosHoje').innerText = '0';
</script>

<?php require_once 'layout/footer.php'; ?>