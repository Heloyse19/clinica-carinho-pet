<?php
if (!isset($logs)) {
    die("Acesso inválido.");
}
$rootDir = realpath(__DIR__ . '/../../../');
require_once $rootDir . '/views/admin/layout/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Gerenciar Emails</h1>
</div>

<!-- Mensagens de feedback -->
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'enviado'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        ✅ Email enviado com sucesso!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'falha'): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        ❌ Falha ao enviar email. Tente novamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- FORMULÁRIO DE ENVIO -->
    <div class="col-md-12 mb-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-send"></i> Enviar Email</h5>
            </div>
            <div class="card-body">
                <form id="emailForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="para" class="form-label">Para (email do tutor) *</label>
                            <input type="email" class="form-control" id="para" name="para" 
                                   placeholder="exemplo@email.com" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="assunto" class="form-label">Assunto *</label>
                            <input type="text" class="form-control" id="assunto" name="assunto" 
                                   placeholder="Assunto do email" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="mensagem" class="form-label">Mensagem *</label>
                        <textarea class="form-control" id="mensagem" name="mensagem" rows="5" 
                                  placeholder="Digite sua mensagem aqui..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" id="btnEnviar">
                        <i class="bi bi-send"></i> Enviar Email
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- HISTÓRICO DE ENVIOS -->
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Histórico de Envios</h5>
                <button class="btn btn-sm btn-light" onclick="toggleHistorico()">
                    <i class="bi bi-eye"></i> Mostrar/Ocultar
                </button>
            </div>
            <div class="card-body" id="historicoBody">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Destinatário</th>
                                <th>Assunto</th>
                                <th>Status</th>
                                <th>Data Envio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr><td colspan="5" class="text-center">Nenhum email enviado ainda.</td></tr>
                            <?php else: ?>
                                <?php foreach ($logs as $log): ?>
                                <tr>
                                    <td><?= $log['id'] ?></td>
                                    <td><?= htmlspecialchars($log['destinatario']) ?></td>
                                    <td><?= htmlspecialchars($log['assunto']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $log['status'] == 'enviado' ? 'success' : 'danger' ?>">
                                            <?= ucfirst($log['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($log['data_envio'])) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
<script src="/clinica-vet/assets/js/config.js"></script>
<script>
    (function() {
        emailjs.init(EMAIL_CONFIG.PUBLIC_KEY);
    })();

    document.getElementById('emailForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const para = document.getElementById('para').value.trim();
        const assunto = document.getElementById('assunto').value.trim();
        const mensagem = document.getElementById('mensagem').value.trim();

        if (!para || !assunto || !mensagem) {
            alert('❌ Por favor, preencha todos os campos.');
            return;
        }

        const btn = document.getElementById('btnEnviar');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span> Enviando...';

        const templateParams = {
            to_email: para,
            assunto: assunto,
            message: mensagem
        };

        emailjs.send(EMAIL_CONFIG.SERVICE_ID, EMAIL_CONFIG.TEMPLATE_ID, templateParams)
            .then(() => {
                return fetch('/clinica-vet/controllers/EmailController.php?action=registrar', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `destinatario=${encodeURIComponent(para)}&assunto=${encodeURIComponent(assunto)}&status=enviado`
                });
            })
            .then(() => {
                alert('✅ Email enviado com sucesso!');
                window.location.reload();
            })
            .catch(error => {
                console.error('Erro ao enviar:', error);
                alert('❌ Falha ao enviar email: ' + (error.text || 'Erro desconhecido'));
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-send"></i> Enviar Email';
            });
    });

    function toggleHistorico() {
        const body = document.getElementById('historicoBody');
        if (body.style.display === 'none') {
            body.style.display = 'block';
        } else {
            body.style.display = 'none';
        }
    }
</script>

<?php require_once $rootDir . '/views/admin/layout/footer.php'; ?>