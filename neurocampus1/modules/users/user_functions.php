<?php
/**
 * Módulo de Usuários - NeuroCampus
 * Gerencia perfil, skills e informações dos usuários
 */

require_once __DIR__ . '/../../config/database.php';

class User {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database;
        $this->db->getConnection();
    }
    
    /**
     * Obter perfil do usuário
     */
    public function getProfile($user_id) {
        $stmt = $this->db->select('tbUtilizadores', ['idUtilizador' => $user_id]);
        return $stmt->fetch();
    }
    
    /**
     * Atualizar perfil do usuário
     */
    public function updateProfile($user_id, $data) {
        $allowed_fields = ['nome', 'biografia', 'foto_perfil', 'curso'];
        $update_data = [];
        
        foreach ($allowed_fields as $field) {
            if (isset($data[$field])) {
                $update_data[$field] = sanitizeInput($data[$field]);
            }
        }
        
        if (empty($update_data)) {
            return ['success' => false, 'message' => 'Nenhum dado para atualizar'];
        }
        
        if ($this->db->update('tbUtilizadores', $update_data, ['idUtilizador' => $user_id])) {
            return ['success' => true, 'message' => 'Perfil atualizado com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao atualizar perfil'];
    }
    
    /**
     * Obter skills do usuário
     */
    public function getUserSkills($user_id) {
        $sql = "SELECT s.*, us.nivel 
                FROM tbSkills s 
                JOIN tbUtilizadorSkills us ON s.idSkill = us.idSkill 
                WHERE us.idUtilizador = ?";
        $stmt = $this->db->executeQuery($sql, [$user_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Adicionar skill ao usuário
     */
    public function addSkill($user_id, $skill_id, $nivel) {
        // Verificar se skill já existe
        $check = $this->db->select('tbUtilizadorSkills', [
            'idUtilizador' => $user_id,
            'idSkill' => $skill_id
        ]);
        
        if ($check->rowCount() > 0) {
            return ['success' => false, 'message' => 'Skill já adicionada'];
        }
        
        $data = [
            'idUtilizador' => $user_id,
            'idSkill' => $skill_id,
            'nivel' => $nivel
        ];
        
        if ($this->db->insert('tbUtilizadorSkills', $data)) {
            return ['success' => true, 'message' => 'Skill adicionada com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao adicionar skill'];
    }
    
    /**
     * Remover skill do usuário
     */
    public function removeSkill($user_id, $skill_id) {
        if ($this->db->delete('tbUtilizadorSkills', [
            'idUtilizador' => $user_id,
            'idSkill' => $skill_id
        ])) {
            return ['success' => true, 'message' => 'Skill removida com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao remover skill'];
    }
    
    /**
     * Obter todas as skills disponíveis
     */
    public function getAllSkills() {
        $stmt = $this->db->select('tbSkills');
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar usuários por nome ou email
     */
    public function searchUsers($query) {
        $sql = "SELECT idUtilizador, nome, email, curso, foto_perfil 
                FROM tbUtilizadores 
                WHERE nome LIKE ? OR email LIKE ? 
                LIMIT 10";
        $search_term = "%" . sanitizeInput($query) . "%";
        $stmt = $this->db->executeQuery($sql, [$search_term, $search_term]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obter reputação do usuário
     */
    public function getReputation($user_id) {
        $stmt = $this->db->select('tbReputacao', ['idUtilizador' => $user_id]);
        return $stmt->fetch();
    }
    
    /**
     * Atualizar reputação do usuário
     */
    public function updateReputation($user_id, $points) {
        $current = $this->getReputation($user_id);
        
        if ($current) {
            $new_points = $current['pontos'] + $points;
            $nivel = $this->calculateLevel($new_points);
            
            $this->db->update('tbReputacao', [
                'pontos' => $new_points,
                'nivel' => $nivel
            ], ['idUtilizador' => $user_id]);
        }
    }
    
    /**
     * Calcular nível baseado nos pontos
     */
    private function calculateLevel($points) {
        if ($points >= 1000) return 'Mestre';
        if ($points >= 500) return 'Avançado';
        if ($points >= 200) return 'Intermediário';
        if ($points >= 50) return 'Júnior';
        return 'Iniciante';
    }
    
    /**
     * Obter ranking de usuários
     */
    public function getTopUsers($limit = 10) {
        $sql = "SELECT u.idUtilizador, u.nome, u.foto_perfil, r.pontos, r.nivel 
                FROM tbUtilizadores u 
                JOIN tbReputacao r ON u.idUtilizador = r.idUtilizador 
                ORDER BY r.pontos DESC 
                LIMIT ?";
        $stmt = $this->db->executeQuery($sql, [$limit]);
        return $stmt->fetchAll();
    }
}
?>
