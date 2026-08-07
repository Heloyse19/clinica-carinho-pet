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

class EmailController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    // Listar todos os envios com informações do agendamento
    public function listar() {
        try {
            $sql = "SELECT el.*, 
                           a.numero_atendimento,
                           a.data_hora,
                           t.nome as tutor_nome,
                           p.nome as pet_nome
                    FROM email_logs el
                    LEFT JOIN agendamentos a ON el.agendamento_id = a.id
                    LEFT JOIN tutores t ON a.tutor_id = t.id
                    LEFT JOIN pets p ON a.pet_id = p.id
                    ORDER BY el.data_envio DESC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }

    // Buscar um log específico
    public function buscar($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM email_logs WHERE id = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }

    // Registrar um novo envio no log (usado após envio bem-sucedido)
    public function registrarEnvio($destinatario, $assunto, $status = 'enviado') {
    try {
        $sql = "INSERT INTO email_logs (destinatario, assunto, status, data_envio) 
                VALUES (:destinatario, :assunto, :status, NOW())";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':destinatario' => $destinatario,
            ':assunto' => $assunto,
            ':status' => $status
        ]);
        return $this->db->lastInsertId();
    } catch (PDOException $e) {
        return false;
    }
}
}

// Roteamento
$action = $_GET['action'] ?? $_POST['action'] ?? 'listar';
$controller = new EmailController();

if ($action === 'listar') {
    $logs = $controller->listar();
    $msg = $_GET['msg'] ?? '';
    include __DIR__ . '/../views/admin/emails/listar.php';
} elseif ($action === 'registrar') {
    $destinatario = $_POST['destinatario'] ?? '';
    $assunto = $_POST['assunto'] ?? '';
    $status = $_POST['status'] ?? 'enviado';
    if ($destinatario && $assunto) {
        $id = $controller->registrarEnvio($destinatario, $assunto, $status);
        echo json_encode(['sucesso' => true, 'id' => $id]);
    } else {
        echo json_encode(['sucesso' => false, 'erro' => 'Dados incompletos']);
    }
    exit;
}
?>