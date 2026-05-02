<?php
/**
 * Configuração da Base de Dados - NeuroCampus
 * Sistema de Rede Social Acadêmica
 */

class Database {
    private $host = "localhost";
    private $db_name = "bdNeurocampus";
    private $username = "root";
    private $password = "";
    private $charset = "utf8mb4";
    
    public $conn;
    
    // Método para obter conexão com PDO
    public function getConnection() {
        $this->conn = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
            
        } catch(PDOException $exception) {
            echo "Erro de conexão: " . $exception->getMessage();
        }
        
        return $this->conn;
    }
    
    // Método para executar queries preparadas
    public function executeQuery($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch(PDOException $exception) {
            echo "Erro na query: " . $exception->getMessage();
            return false;
        }
    }
    
    // Método para inserir dados
    public function insert($table, $data) {
        $columns = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), "?"));
        $values = array_values($data);
        
        $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
        return $this->executeQuery($sql, $values);
    }
    
    // Método para selecionar dados
    public function select($table, $conditions = [], $columns = "*", $limit = null) {
        $sql = "SELECT $columns FROM $table";
        $params = [];
        
        if (!empty($conditions)) {
            $where_clauses = [];
            foreach ($conditions as $column => $value) {
                $where_clauses[] = "$column = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(" AND ", $where_clauses);
        }
        
        if ($limit) {
            $sql .= " LIMIT $limit";
        }
        
        return $this->executeQuery($sql, $params);
    }
    
    // Método para atualizar dados
    public function update($table, $data, $conditions) {
        $set_clauses = [];
        $params = [];
        
        foreach ($data as $column => $value) {
            $set_clauses[] = "$column = ?";
            $params[] = $value;
        }
        
        $where_clauses = [];
        foreach ($conditions as $column => $value) {
            $where_clauses[] = "$column = ?";
            $params[] = $value;
        }
        
        $sql = "UPDATE $table SET " . implode(", ", $set_clauses) . " WHERE " . implode(" AND ", $where_clauses);
        return $this->executeQuery($sql, $params);
    }
    
    // Método para deletar dados
    public function delete($table, $conditions) {
        $where_clauses = [];
        $params = [];
        
        foreach ($conditions as $column => $value) {
            $where_clauses[] = "$column = ?";
            $params[] = $value;
        }
        
        $sql = "DELETE FROM $table WHERE " . implode(" AND ", $where_clauses);
        return $this->executeQuery($sql, $params);
    }
    
    // Método para obter último ID inserido
    public function lastInsertId() {
        return $this->conn->lastInsertId();
    }
}

// Função para sanitizar dados de entrada
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Função para validar email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Função para gerar hash de senha
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Função para verificar senha
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
?>
