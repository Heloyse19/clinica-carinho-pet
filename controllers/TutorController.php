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

class TutorController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Listar todos os tutores
    public function listar() {
        try {
            $stmt = $this->db->query("SELECT * FROM tutores ORDER BY id ASC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    public function buscar($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM tutores WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }

    public function inserir($dados) {
        $erros = $this->validarDados($dados);
        if (!empty($erros)) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        try {
            $stmt = $this->db->prepare("SELECT id FROM tutores WHERE cpf = :cpf OR email = :email");
            $stmt->execute([':cpf' => $dados['cpf'], ':email' => $dados['email']]);
            if ($stmt->fetch()) {
                return ['sucesso' => false, 'erros' => ['CPF ou e-mail já cadastrado.']];
            }

            $timezone = new DateTimeZone('America/Sao_Paulo');
            $agora = new DateTime('now', $timezone);
            $dataHoraBrasilia = $agora->format('Y-m-d H:i:s');

            $senhaHash = password_hash($dados['senha'], PASSWORD_DEFAULT);
            $sql = "INSERT INTO tutores (nome, cpf, telefone, email, senha_hash, created_at) 
                    VALUES (:nome, :cpf, :telefone, :email, :senha_hash, :created_at)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                ':nome' => $dados['nome'],
                ':cpf' => $dados['cpf'],
                ':telefone' => $dados['telefone'],
                ':email' => $dados['email'],
                ':senha_hash' => $senhaHash,
                ':created_at' => $dataHoraBrasilia
            ]);
            return ['sucesso' => true, 'id' => $this->db->lastInsertId()];
        } catch (PDOException $e) {
            return ['sucesso' => false, 'erros' => ['Erro ao salvar: ' . $e->getMessage()]];
        }
    }

    public function atualizar($id, $dados) {
        $erros = $this->validarDados($dados, $id);
        if (!empty($erros)) {
            return ['sucesso' => false, 'erros' => $erros];
        }

        try {
            $stmt = $this->db->prepare("SELECT id FROM tutores WHERE (cpf = :cpf OR email = :email) AND id != :id");
            $stmt->execute([':cpf' => $dados['cpf'], ':email' => $dados['email'], ':id' => $id]);
            if ($stmt->fetch()) {
                return ['sucesso' => false, 'erros' => ['CPF ou e-mail já cadastrado por outro tutor.']];
            }

            $sql = "UPDATE tutores SET nome = :nome, cpf = :cpf, telefone = :telefone, email = :email";
            $params = [
                ':nome' => $dados['nome'],
                ':cpf' => $dados['cpf'],
                ':telefone' => $dados['telefone'],
                ':email' => $dados['email'],
                ':id' => $id
            ];
            if (!empty($dados['senha'])) {
                $sql .= ", senha_hash = :senha_hash";
                $params[':senha_hash'] = password_hash($dados['senha'], PASSWORD_DEFAULT);
            }
            $sql .= " WHERE id = :id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return ['sucesso' => true];
        } catch (PDOException $e) {
            return ['sucesso' => false, 'erros' => ['Erro ao atualizar: ' . $e->getMessage()]];
        }
    }

    public function excluir($id) {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM pets WHERE tutor_id = :id");
            $stmt->execute([':id' => $id]);
            if ($stmt->fetchColumn() > 0) {
                return ['sucesso' => false, 'erros' => ['Não é possível excluir: este tutor possui pets cadastrados.']];
            }
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM agendamentos WHERE tutor_id = :id");
            $stmt->execute([':id' => $id]);
            if ($stmt->fetchColumn() > 0) {
                return ['sucesso' => false, 'erros' => ['Não é possível excluir: este tutor possui agendamentos.']];
            }

            $stmt = $this->db->prepare("DELETE FROM tutores WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return ['sucesso' => true];
        } catch (PDOException $e) {
            return ['sucesso' => false, 'erros' => ['Erro ao excluir: ' . $e->getMessage()]];
        }
    }

    private function validarDados($dados, $id = null) {
        $erros = [];
        if (empty($dados['nome']) || strlen($dados['nome']) < 3) {
            $erros[] = "Nome deve ter pelo menos 3 caracteres.";
        }
        if (empty($dados['cpf']) || !preg_match('/^\d{3}\.\d{3}\.\d{3}-\d{2}$|^\d{11}$/', $dados['cpf'])) {
            $erros[] = "CPF inválido. Use formato 000.000.000-00 ou apenas números.";
        }
        if (!empty($dados['telefone']) && !preg_match('/^\(?\d{2}\)?\s?\d{4,5}-?\d{4}$/', $dados['telefone'])) {
            $erros[] = "Telefone inválido. Use formato (81) 99999-9999.";
        }
        if (empty($dados['email']) || !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            $erros[] = "E-mail inválido.";
        }
        if ($id === null && empty($dados['senha'])) {
            $erros[] = "Senha é obrigatória.";
        } elseif (!empty($dados['senha'])) {
            $senha = $dados['senha'];
            $temMaiuscula = preg_match('/[A-Z]/', $senha);
            $temMinuscula = preg_match('/[a-z]/', $senha);
            $temNumero = preg_match('/[0-9]/', $senha);
            $temEspecial = preg_match('/[\W_]/', $senha);
            $tamanhoMinimo = strlen($senha) >= 8;
            if (!$temMaiuscula || !$temMinuscula || !$temNumero || !$temEspecial || !$tamanhoMinimo) {
                $erros[] = "A senha deve ter no mínimo 8 caracteres, incluindo letra maiúscula, minúscula, número e caractere especial (ex: @, #, $, %, etc.).";
            }
        }
        return $erros;
    }
}

$action = $_GET['action'] ?? $_POST['action'] ?? 'listar';
$controller = new TutorController();

if ($action === 'listar') {
    $tutores = $controller->listar();
    $msg = $_GET['msg'] ?? '';
    include __DIR__ . '/../views/admin/tutores/listar.php';
} elseif ($action === 'cadastrar') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $resultado = $controller->inserir($_POST);
        if ($resultado['sucesso']) {
            header("Location: /clinica-vet/controllers/TutorController.php?action=listar&msg=sucesso_cadastro");
            exit;
        } else {
            $erros = $resultado['erros'];
            include __DIR__ . '/../views/admin/tutores/cadastrar.php';
        }
    } else {
        include __DIR__ . '/../views/admin/tutores/cadastrar.php';
    }
} elseif ($action === 'editar') {
    $id = $_GET['id'] ?? $_POST['id'] ?? 0;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $resultado = $controller->atualizar($id, $_POST);
        if ($resultado['sucesso']) {
            header("Location: /clinica-vet/controllers/TutorController.php?action=listar&msg=sucesso_edicao");
            exit;
        } else {
            $erros = $resultado['erros'];
            $tutor = $controller->buscar($id);
            include __DIR__ . '/../views/admin/tutores/editar.php';
        }
    } else {
        $tutor = $controller->buscar($id);
        if (!$tutor) {
            header("Location: /clinica-vet/controllers/TutorController.php?action=listar&msg=erro_nao_encontrado");
            exit;
        }
        include __DIR__ . '/../views/admin/tutores/editar.php';
    }
} elseif ($action === 'excluir') {
    $id = $_GET['id'] ?? 0;
    $resultado = $controller->excluir($id);
    if ($resultado['sucesso']) {
        header("Location: /clinica-vet/controllers/TutorController.php?action=listar&msg=sucesso_exclusao");
    } else {
        $erro = implode(' ', $resultado['erros']);
        header("Location: /clinica-vet/controllers/TutorController.php?action=listar&msg=erro_exclusao&detalhe=" . urlencode($erro));
    }
    exit;
}
?>