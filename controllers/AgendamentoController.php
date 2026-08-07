<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

date_default_timezone_set('America/Sao_Paulo');

if (!isset($_SESSION['admin_logado'])) {
    header("Location: /clinica-vet/views/admin/login.php");
    exit;
}

require_once __DIR__ . '/../config/database.php';

class AgendamentoController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Gera número de atendimento no formato A001, A002...
    private function gerarNumeroAtendimento() {
        $stmt = $this->db->query("SELECT MAX(numero_atendimento) as ultimo FROM agendamentos");
        $row = $stmt->fetch();
        if (!$row['ultimo']) {
            return 'A001';
        }
        $num = (int) substr($row['ultimo'], 1);
        $novoNum = $num + 1;
        return 'A' . str_pad($novoNum, 3, '0', STR_PAD_LEFT);
    }

    // Listar todos os agendamentos (com nome tutor, pet, admin)
    public function listar() {
        try {
            $sql = "SELECT a.*, 
                           t.nome as tutor_nome, 
                           p.nome as pet_nome,
                           adm.nome as admin_nome
                    FROM agendamentos a
                    LEFT JOIN tutores t ON a.tutor_id = t.id
                    LEFT JOIN pets p ON a.pet_id = p.id
                    LEFT JOIN admins adm ON a.created_by = adm.id
                    ORDER BY a.data_hora DESC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Buscar um agendamento por ID
    public function buscar($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM agendamentos WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }

    // Buscar tutores para o select
    public function listarTutores() {
        try {
            $stmt = $this->db->query("SELECT id, nome FROM tutores ORDER BY nome");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Buscar pets de um tutor específico
    public function listarPetsPorTutor($tutor_id) {
        try {
            $stmt = $this->db->prepare("SELECT id, nome FROM pets WHERE tutor_id = :tutor_id ORDER BY nome");
            $stmt->execute([':tutor_id' => $tutor_id]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Inserir novo agendamento
    public function inserir($dados) {
        $erros = $this->validarDados($dados);
        if (!empty($erros)) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        if (strtotime($dados['data_hora']) < time()) {
            $erros[] = "A data e hora do agendamento não podem ser no passado.";
        }

        try {
            $numero = $this->gerarNumeroAtendimento();
            $agora = (new DateTime('now', new DateTimeZone('America/Sao_Paulo')))->format('Y-m-d H:i:s');

            $sql = "INSERT INTO agendamentos 
                    (tutor_id, pet_id, tipo, data_hora, observacoes, status, numero_atendimento, created_by, created_at) 
                    VALUES 
                    (:tutor_id, :pet_id, :tipo, :data_hora, :observacoes, 'pendente', :numero_atendimento, :created_by, :created_at)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':tutor_id' => $dados['tutor_id'],
                ':pet_id' => $dados['pet_id'],
                ':tipo' => $dados['tipo'],
                ':data_hora' => $dados['data_hora'],
                ':observacoes' => $dados['observacoes'] ?? null,
                ':numero_atendimento' => $numero,
                ':created_by' => $_SESSION['admin_id'],
                ':created_at' => $agora
            ]);
            return ['sucesso' => true, 'id' => $this->db->lastInsertId()];
        } catch (PDOException $e) {
            return ['sucesso' => false, 'erros' => ['Erro ao salvar: ' . $e->getMessage()]];
        }
    }

    // Atualizar agendamento (status, data, observações – sem alterar created_by nem número)
    public function atualizar($id, $dados) {
        $erros = $this->validarDados($dados, true);
        if (!empty($erros)) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        try {
            $sql = "UPDATE agendamentos SET 
                        tutor_id = :tutor_id, 
                        pet_id = :pet_id, 
                        tipo = :tipo, 
                        data_hora = :data_hora, 
                        observacoes = :observacoes,
                        status = :status
                    WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':tutor_id' => $dados['tutor_id'],
                ':pet_id' => $dados['pet_id'],
                ':tipo' => $dados['tipo'],
                ':data_hora' => $dados['data_hora'],
                ':observacoes' => $dados['observacoes'] ?? null,
                ':status' => $dados['status'],
                ':id' => $id
            ]);
            return ['sucesso' => true];
        } catch (PDOException $e) {
            return ['sucesso' => false, 'erros' => ['Erro ao atualizar: ' . $e->getMessage()]];
        }
    }

    // Excluir agendamento
    public function excluir($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM agendamentos WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['sucesso' => true];
        } catch (PDOException $e) {
            return ['sucesso' => false, 'erros' => ['Erro ao excluir: ' . $e->getMessage()]];
        }
    }

    private function validarDados($dados, $isUpdate = false) {
        $erros = [];
        if (empty($dados['tutor_id'])) {
            $erros[] = "Selecione um tutor.";
        }
        if (empty($dados['pet_id'])) {
            $erros[] = "Selecione um pet.";
        }
        if (empty($dados['tipo']) || !in_array($dados['tipo'], ['consulta', 'exame', 'cirurgia'])) {
            $erros[] = "Tipo de atendimento inválido.";
        }
        if (empty($dados['data_hora'])) {
            $erros[] = "Data e hora são obrigatórias.";
        }
        if ($isUpdate && empty($dados['status']) || ($isUpdate && !in_array($dados['status'], ['pendente', 'confirmado', 'cancelado', 'concluido']))) {
            $erros[] = "Status inválido.";
        }
        return $erros;
    }
}

// Roteamento
$action = $_GET['action'] ?? $_POST['action'] ?? 'listar';
$controller = new AgendamentoController();

if ($action === 'buscar_pets') {
    $tutor_id = $_GET['tutor_id'] ?? 0;
    if ($tutor_id) {
        $pets = $controller->listarPetsPorTutor($tutor_id);
        header('Content-Type: application/json');
        echo json_encode($pets);
    } else {
        echo json_encode([]);
    }
    exit;
}

if ($action === 'buscar') {
    $id = $_GET['id'] ?? 0;
    $agendamento = $controller->buscar($id);
    if ($agendamento) {
        // Busca também tutor e pet para enviar no email
        $stmt = $controller->db->prepare("SELECT t.nome as tutor_nome, p.nome as pet_nome, t.email as tutor_email 
                                          FROM agendamentos a
                                          JOIN tutores t ON a.tutor_id = t.id
                                          JOIN pets p ON a.pet_id = p.id
                                          WHERE a.id = :id");
        $stmt->execute([':id' => $id]);
        $dados = $stmt->fetch();
        $agendamento['tutor_nome'] = $dados['tutor_nome'];
        $agendamento['pet_nome'] = $dados['pet_nome'];
        $agendamento['tutor_email'] = $dados['tutor_email'];
        header('Content-Type: application/json');
        echo json_encode($agendamento);
    } else {
        echo json_encode(['erro' => 'Agendamento não encontrado']);
    }
    exit;
}

if ($action === 'listar') {
    $agendamentos = $controller->listar();
    $msg = $_GET['msg'] ?? '';
    include __DIR__ . '/../views/admin/agendamentos/listar.php';
} 
elseif ($action === 'cadastrar') {
    $tutores = $controller->listarTutores();
    $pets = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $resultado = $controller->inserir($_POST);
        if ($resultado['sucesso']) {
            header("Location: /clinica-vet/controllers/AgendamentoController.php?action=listar&msg=sucesso_cadastro");
            exit;
        } else {
            $erros = $resultado['erros'];
            // Recupera dados do post para manter no formulário
            $old = $_POST;
            include __DIR__ . '/../views/admin/agendamentos/cadastrar.php';
        }
    } else {
        // Se tiver tutor_id via GET (opcional), já carrega os pets
        $tutor_id = $_GET['tutor_id'] ?? 0;
        if ($tutor_id) {
            $pets = $controller->listarPetsPorTutor($tutor_id);
        }
        include __DIR__ . '/../views/admin/agendamentos/cadastrar.php';
    }
} 
elseif ($action === 'editar') {
    $id = $_GET['id'] ?? $_POST['id'] ?? 0;
    $tutores = $controller->listarTutores();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $resultado = $controller->atualizar($id, $_POST);
        if ($resultado['sucesso']) {
            header("Location: /clinica-vet/controllers/AgendamentoController.php?action=listar&msg=sucesso_edicao");
            exit;
        } else {
            $erros = $resultado['erros'];
            $agendamento = $controller->buscar($id);
            $pets = $controller->listarPetsPorTutor($agendamento['tutor_id']);
            include __DIR__ . '/../views/admin/agendamentos/editar.php';
        }
    } else {
        $agendamento = $controller->buscar($id);
        if (!$agendamento) {
            header("Location: /clinica-vet/controllers/AgendamentoController.php?action=listar&msg=erro_nao_encontrado");
            exit;
        }
        $pets = $controller->listarPetsPorTutor($agendamento['tutor_id']);
        include __DIR__ . '/../views/admin/agendamentos/editar.php';
    }
} 
elseif ($action === 'excluir') {
    $id = $_GET['id'] ?? 0;
    $resultado = $controller->excluir($id);
    if ($resultado['sucesso']) {
        header("Location: /clinica-vet/controllers/AgendamentoController.php?action=listar&msg=sucesso_exclusao");
    } else {
        $erro = implode(' ', $resultado['erros']);
        header("Location: /clinica-vet/controllers/AgendamentoController.php?action=listar&msg=erro_exclusao&detalhe=" . urlencode($erro));
    }
    exit;
}
?>