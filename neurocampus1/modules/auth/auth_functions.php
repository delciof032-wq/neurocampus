<?php
/**
 * Módulo de Autenticação - NeuroCampus
 * Gerencia login, registro e sessões de usuários
 */

require_once __DIR__ . '/../../config/database.php';

class Auth {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database;
        // Garantir que a conexão seja estabelecida
        $this->db->getConnection();
    }
    
    /**
     * Registrar novo usuário
     */
    public function register($nome, $email, $password, $curso) {
        // Validar dados
        if (empty($nome) || empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Todos os campos são obrigatórios'];
        }
        
        if (!validateEmail($email)) {
            return ['success' => false, 'message' => 'Email inválido'];
        }
        
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'A senha deve ter pelo menos 6 caracteres'];
        }
        
        // Verificar se email já existe
        $check = $this->db->select('tbUtilizadores', ['email' => $email]);
        if ($check && $check->rowCount() > 0) {
            return ['success' => false, 'message' => 'Este email já está cadastrado'];
        }
        
        // Inserir novo usuário
        $hashed_password = hashPassword($password);
        $data = [
            'nome' => sanitizeInput($nome),
            'email' => sanitizeInput($email),
            'palavra_passe' => $hashed_password,
            'curso' => sanitizeInput($curso)
        ];
        
        if ($this->db->insert('tbUtilizadores', $data)) {
            $user_id = $this->db->lastInsertId();
            
            // Criar entrada na tabela de reputação
            $this->db->insert('tbReputacao', [
                'idUtilizador' => $user_id,
                'pontos' => 0,
                'nivel' => 'Iniciante'
            ]);
            
            return ['success' => true, 'message' => 'Usuário cadastrado com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao cadastrar usuário'];
    }
    
    /**
     * Login de usuário
     */
    public function login($email, $password) {
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Email e senha são obrigatórios'];
        }
        
        $stmt = $this->db->select('tbUtilizadores', ['email' => $email]);
        $user = $stmt ? $stmt->fetch() : null;
        
        if ($user && verifyPassword($password, $user['palavra_passe'])) {
            // Iniciar sessão
            session_start();
            $_SESSION['idUtilizador'] = $user['idUtilizador'];
            $_SESSION['nome'] = $user['nome'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['curso'] = $user['curso'];
            
            return ['success' => true, 'message' => 'Login realizado com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Email ou senha incorretos'];
    }
    
    /**
     * Verificar se usuário está logado
     */
    public function isLoggedIn() {
        session_start();
        return isset($_SESSION['idUtilizador']);
    }
    
    /**
     * Obter dados do usuário logado
     */
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            $stmt = $this->db->select('tbUtilizadores', ['idUtilizador' => $_SESSION['idUtilizador']]);
            return $stmt ? $stmt->fetch() : null;
        }
        return null;
    }
    
    /**
     * Logout
     */
    public function logout() {
        session_start();
        session_destroy();
        return ['success' => true, 'message' => 'Logout realizado com sucesso!'];
    }
    
    /**
     * Proteger página - redirecionar se não estiver logado
     */
    public function protectPage() {
        if (!$this->isLoggedIn()) {
            header("Location: ../public/login.php");
            exit();
        }
    }
}

?>
