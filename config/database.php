<?php

class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        // 1. Carrega o arquivo .env
        $this->loadEnv(__DIR__ . '/../.env');
        
        $host = $_ENV['DB_HOST'];
        $port = $_ENV['DB_PORT'];
        $dbname = $_ENV['DB_NAME'];
        $username = $_ENV['DB_USER'];
        $password = $_ENV['DB_PASSWORD'];

        $caminhoCertificado = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'ca.pem';
        
        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        
        if (file_exists($caminhoCertificado)) {
            $dsn .= ";sslmode=verify-ca;sslrootcert={$caminhoCertificado}";
        } else {
            $dsn .= ";sslmode=required";
        }

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->conn = new PDO($dsn, $username, $password, $options);
            $this->conn->exec("SET time_zone = '-03:00'");
            
        } catch (PDOException $e) {
            die("Erro na conexão com o banco de dados. Contate o administrador.<br>Detalhe técnico: " . $e->getMessage());
        }
    }

    private function loadEnv($path) {
        if (!file_exists($path)) {
            throw new \Exception("Arquivo .env não encontrado em: {$path}");
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);
            
            if (preg_match('/^"(.+)"$/', $value, $matches)) {
                $value = $matches[1];
            } elseif (preg_match("/^'(.+)'$/", $value, $matches)) {
                $value = $matches[1];
            }
            
            if (!array_key_exists($name, $_ENV)) {
                putenv(sprintf("%s=%s", $name, $value));
                $_ENV[$name] = $value;
            }
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>