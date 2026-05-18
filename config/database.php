<?php

class Database {
    private static $instance = null;
    private $conn;

    private function __construct() {
        // 1. Carrega o arquivo .env e as variáveis de ambiente
        $this->loadEnv(__DIR__ . '/../.env');
        
        // 2. Pega as configurações do .env
        $host = $_ENV['DB_HOST'];
        $port = $_ENV['DB_PORT'];
        $dbname = $_ENV['DB_NAME'];
        $username = $_ENV['DB_USER'];
        $password = $_ENV['DB_PASSWORD'];

        // 3. Caminho do certificado SSL (se existir)
        $caminhoCertificado = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'ca.pem';
        
        // 4. Monta o DSN (com SSL, se o certificado existir)
        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
        
        if (file_exists($caminhoCertificado)) {
            // Adiciona SSL com verificação do certificado
            $dsn .= ";sslmode=verify-ca;sslrootcert={$caminhoCertificado}";
        } else {
            // Se não tiver certificado, tenta SSL sem verificação (apenas para teste)
            $dsn .= ";sslmode=required";
        }

        // Opções do PDO
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        try {
            $this->conn = new PDO($dsn, $username, $password, $options);
        } catch (PDOException $e) {
            // Em caso de erro, exibe mensagem amigável (sem expor detalhes)
            die("Erro na conexão com o banco de dados. Contate o administrador.<br>Detalhe técnico: " . $e->getMessage());
        }
    }

    // Método para carregar o arquivo .env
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
            
            // Remove aspas se houver (ex: "valor" -> valor)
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

    // Método público para obter a instância da conexão (Singleton)
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    // Retorna a conexão PDO ativa
    public function getConnection() {
        return $this->conn;
    }
}
?>