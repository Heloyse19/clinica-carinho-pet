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

class PetController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Listar todos os pets (com nome do tutor)
    public function listar() {
        try {
            $sql = "SELECT pets.*, tutores.nome as tutor_nome 
                    FROM pets 
                    INNER JOIN tutores ON pets.tutor_id = tutores.id 
                    ORDER BY pets.id ASC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Buscar um pet por ID
    public function buscar($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM pets WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }

    // Buscar todos os tutores para o select
    public function listarTutores() {
        try {
            $stmt = $this->db->query("SELECT id, nome FROM tutores ORDER BY nome ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Inserir novo pet
    public function inserir($dados) {
        $erros = $this->validarDados($dados);
        if (!empty($erros)) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        try {
            $sql = "INSERT INTO pets (tutor_id, nome, raca, peso, data_nascimento, created_at) 
        VALUES (:tutor_id, :nome, :raca, :peso, :data_nascimento, :created_at)";
            $stmt = $this->db->prepare($sql);
            $dataHoraBrasilia = date('Y-m-d H:i:s');
            $stmt->execute([
                ':tutor_id' => $dados['tutor_id'],
                ':nome' => $dados['nome'],
                ':raca' => $dados['raca'],
                ':peso' => !empty($dados['peso']) ? $dados['peso'] : null,
                ':data_nascimento' => !empty($dados['data_nascimento']) ? $dados['data_nascimento'] : null,
                ':created_at' => $dataHoraBrasilia
            ]);
            return ['sucesso' => true, 'id' => $this->db->lastInsertId()];
        } catch (PDOException $e) {
            return ['sucesso' => false, 'erros' => ['Erro ao salvar: ' . $e->getMessage()]];
        }
    }

    // Atualizar pet
    public function atualizar($id, $dados) {
        $erros = $this->validarDados($dados);
        if (!empty($erros)) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        try {
            $sql = "UPDATE pets SET tutor_id = :tutor_id, nome = :nome, raca = :raca, 
                    peso = :peso, data_nascimento = :data_nascimento WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':tutor_id' => $dados['tutor_id'],
                ':nome' => $dados['nome'],
                ':raca' => $dados['raca'],
                ':peso' => !empty($dados['peso']) ? $dados['peso'] : null,
                ':data_nascimento' => !empty($dados['data_nascimento']) ? $dados['data_nascimento'] : null,
                ':id' => $id
            ]);
            return ['sucesso' => true];
        } catch (PDOException $e) {
            return ['sucesso' => false, 'erros' => ['Erro ao atualizar: ' . $e->getMessage()]];
        }
    }

    // Excluir pet (verificar se tem agendamentos)
    public function excluir($id) {
        try {
            // Verifica se existem agendamentos vinculados
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM agendamentos WHERE pet_id = :id");
            $stmt->execute([':id' => $id]);
            if ($stmt->fetchColumn() > 0) {
                return ['sucesso' => false, 'erros' => ['Não é possível excluir: este pet possui agendamentos.']];
            }

            $stmt = $this->db->prepare("DELETE FROM pets WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['sucesso' => true];
        } catch (PDOException $e) {
            return ['sucesso' => false, 'erros' => ['Erro ao excluir: ' . $e->getMessage()]];
        }
    }

    private function validarDados($dados) {
        $erros = [];
        if (empty($dados['tutor_id'])) {
            $erros[] = "Selecione um tutor.";
        }
        if (empty($dados['nome']) || strlen($dados['nome']) < 2) {
            $erros[] = "Nome do pet deve ter pelo menos 2 caracteres.";
        }
        if (!empty($dados['peso']) && (!is_numeric($dados['peso']) || $dados['peso'] <= 0)) {
            $erros[] = "Peso deve ser um número positivo.";
        }
        return $erros;
    }
}

// Roteamento
$action = $_GET['action'] ?? $_POST['action'] ?? 'listar';
$controller = new PetController();

if ($action === 'listar') {
    $pets = $controller->listar();
    $msg = $_GET['msg'] ?? '';
    include __DIR__ . '/../views/admin/pets/listar.php';
} elseif ($action === 'cadastrar') {
    $tutores = $controller->listarTutores();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $resultado = $controller->inserir($_POST);
        if ($resultado['sucesso']) {
            header("Location: /clinica-vet/controllers/PetController.php?action=listar&msg=sucesso_cadastro");
            exit;
        } else {
            $erros = $resultado['erros'];
            include __DIR__ . '/../views/admin/pets/cadastrar.php';
        }
    } else {
        include __DIR__ . '/../views/admin/pets/cadastrar.php';
    }
} elseif ($action === 'editar') {
    $id = $_GET['id'] ?? $_POST['id'] ?? 0;
    $tutores = $controller->listarTutores();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $resultado = $controller->atualizar($id, $_POST);
        if ($resultado['sucesso']) {
            header("Location: /clinica-vet/controllers/PetController.php?action=listar&msg=sucesso_edicao");
            exit;
        } else {
            $erros = $resultado['erros'];
            $pet = $controller->buscar($id);
            include __DIR__ . '/../views/admin/pets/editar.php';
        }
    } else {
        $pet = $controller->buscar($id);
        if (!$pet) {
            header("Location: /clinica-vet/controllers/PetController.php?action=listar&msg=erro_nao_encontrado");
            exit;
        }
        include __DIR__ . '/../views/admin/pets/editar.php';
    }
} elseif ($action === 'excluir') {
    $id = $_GET['id'] ?? 0;
    $resultado = $controller->excluir($id);
    if ($resultado['sucesso']) {
        header("Location: /clinica-vet/controllers/PetController.php?action=listar&msg=sucesso_exclusao");
    } else {
        $erro = implode(' ', $resultado['erros']);
        header("Location: /clinica-vet/controllers/PetController.php?action=listar&msg=erro_exclusao&detalhe=" . urlencode($erro));
    }
    exit;
}
?>