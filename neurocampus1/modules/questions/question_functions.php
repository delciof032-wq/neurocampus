<?php
/**
 * Módulo de Perguntas - NeuroCampus
 * Gerencia fórum de perguntas e respostas
 */

require_once __DIR__ . '/../../config/database.php';

class Question {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database;
        $this->db->getConnection();
    }
    
    /**
     * Criar nova pergunta
     */
    public function createQuestion($user_id, $titulo, $conteudo) {
        if (empty($titulo) || empty($conteudo)) {
            return ['success' => false, 'message' => 'Título e conteúdo são obrigatórios'];
        }
        
        $data = [
            'idUtilizador' => $user_id,
            'titulo' => sanitizeInput($titulo),
            'conteudo' => sanitizeInput($conteudo)
        ];
        
        if ($this->db->insert('tbPerguntas', $data)) {
            // Adicionar pontos de reputação
            require_once __DIR__ . '/../users/user_functions.php';
            $user = new User();
            $user->updateReputation($user_id, 10);
            
            return ['success' => true, 'message' => 'Pergunta publicada com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao publicar pergunta'];
    }
    
    /**
     * Obter lista de perguntas
     */
    public function getQuestions($limit = 20, $offset = 0) {
        $sql = "SELECT p.*, u.nome, u.foto_perfil,
                (SELECT COUNT(*) FROM tbRespostas WHERE idPergunta = p.idPergunta) as num_respostas
                FROM tbPerguntas p 
                JOIN tbUtilizadores u ON p.idUtilizador = u.idUtilizador 
                ORDER BY p.data_criacao DESC 
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->executeQuery($sql, [$limit, $offset]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obter pergunta específica
     */
    public function getQuestion($question_id) {
        $sql = "SELECT p.*, u.nome, u.foto_perfil 
                FROM tbPerguntas p 
                JOIN tbUtilizadores u ON p.idUtilizador = u.idUtilizador 
                WHERE p.idPergunta = ?";
        
        $stmt = $this->db->executeQuery($sql, [$question_id]);
        return $stmt->fetch();
    }
    
    /**
     * Adicionar resposta
     */
    public function addAnswer($user_id, $question_id, $conteudo) {
        if (empty($conteudo)) {
            return ['success' => false, 'message' => 'A resposta não pode estar vazia'];
        }
        
        $data = [
            'idPergunta' => $question_id,
            'idUtilizador' => $user_id,
            'conteudo' => sanitizeInput($conteudo)
        ];
        
        if ($this->db->insert('tbRespostas', $data)) {
            // Adicionar pontos de reputação
            require_once __DIR__ . '/../users/user_functions.php';
            $user = new User();
            $user->updateReputation($user_id, 15);
            
            return ['success' => true, 'message' => 'Resposta adicionada com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao adicionar resposta'];
    }
    
    /**
     * Obter respostas de uma pergunta
     */
    public function getAnswers($question_id) {
        $sql = "SELECT r.*, u.nome, u.foto_perfil 
                FROM tbRespostas r 
                JOIN tbUtilizadores u ON r.idUtilizador = u.idUtilizador 
                WHERE r.idPergunta = ? 
                ORDER BY r.melhor_resposta DESC, r.data_criacao ASC";
        
        $stmt = $this->db->executeQuery($sql, [$question_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Marcar resposta como melhor
     */
    public function markBestAnswer($question_id, $answer_id, $user_id) {
        // Verificar se o usuário é o dono da pergunta
        $question = $this->db->select('tbPerguntas', [
            'idPergunta' => $question_id,
            'idUtilizador' => $user_id
        ]);
        
        if ($question->rowCount() === 0) {
            return ['success' => false, 'message' => 'Você não tem permissão para marcar esta resposta'];
        }
        
        // Remover marcação de outras respostas
        $this->db->update('tbRespostas', ['melhor_resposta' => false], ['idPergunta' => $question_id]);
        
        // Marcar esta resposta como melhor
        if ($this->db->update('tbRespostas', ['melhor_resposta' => true], ['idResposta' => $answer_id])) {
            // Adicionar pontos extras ao autor da resposta
            $answer = $this->db->select('tbRespostas', ['idResposta' => $answer_id])->fetch();
            require_once __DIR__ . '/../users/user_functions.php';
            $user = new User();
            $user->updateReputation($answer['idUtilizador'], 25);
            
            return ['success' => true, 'message' => 'Resposta marcada como melhor!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao marcar resposta'];
    }
    
    /**
     * Buscar perguntas
     */
    public function searchQuestions($query) {
        $sql = "SELECT p.*, u.nome, u.foto_perfil,
                (SELECT COUNT(*) FROM tbRespostas WHERE idPergunta = p.idPergunta) as num_respostas
                FROM tbPerguntas p 
                JOIN tbUtilizadores u ON p.idUtilizador = u.idUtilizador 
                WHERE p.titulo LIKE ? OR p.conteudo LIKE ? 
                ORDER BY p.data_criacao DESC 
                LIMIT 20";
        
        $search_term = "%" . sanitizeInput($query) . "%";
        $stmt = $this->db->executeQuery($sql, [$search_term, $search_term]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obter perguntas de um usuário
     */
    public function getUserQuestions($user_id, $limit = 10) {
        $sql = "SELECT p.*, u.nome, u.foto_perfil,
                (SELECT COUNT(*) FROM tbRespostas WHERE idPergunta = p.idPergunta) as num_respostas
                FROM tbPerguntas p 
                JOIN tbUtilizadores u ON p.idUtilizador = u.idUtilizador 
                WHERE p.idUtilizador = ? 
                ORDER BY p.data_criacao DESC 
                LIMIT ?";
        
        $stmt = $this->db->executeQuery($sql, [$user_id, $limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Excluir pergunta
     */
    public function deleteQuestion($user_id, $question_id) {
        // Verificar se o usuário é o dono da pergunta
        $question = $this->db->select('tbPerguntas', [
            'idPergunta' => $question_id,
            'idUtilizador' => $user_id
        ]);
        
        if ($question->rowCount() === 0) {
            return ['success' => false, 'message' => 'Você não tem permissão para excluir esta pergunta'];
        }
        
        if ($this->db->delete('tbPerguntas', ['idPergunta' => $question_id])) {
            return ['success' => true, 'message' => 'Pergunta excluída com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao excluir pergunta'];
    }
}
?>
