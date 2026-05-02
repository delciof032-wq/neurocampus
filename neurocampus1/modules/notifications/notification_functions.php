<?php
/**
 * Módulo de Notificações - NeuroCampus
 * Gerencia notificações do sistema
 */

require_once __DIR__ . '/../../config/database.php';

class Notification {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database;
        $this->db->getConnection();
    }
    
    /**
     * Criar notificação
     */
    public function createNotification($user_id, $mensagem, $link = null) {
        $data = [
            'idUtilizador' => $user_id,
            'mensagem' => sanitizeInput($mensagem),
            'link' => $link ? sanitizeInput($link) : null,
            'lida' => false
        ];
        
        return $this->db->insert('tbNotificacoes', $data);
    }
    
    /**
     * Obter notificações do usuário
     */
    public function getUserNotifications($user_id, $limit = 20, $unread_only = false) {
        $sql = "SELECT * FROM tbNotificacoes 
                WHERE idUtilizador = ?";
        
        if ($unread_only) {
            $sql .= " AND lida = false";
        }
        
        $sql .= " ORDER BY data_criacao DESC LIMIT ?";
        
        $stmt = $this->db->executeQuery($sql, [$user_id, $limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Marcar notificação como lida
     */
    public function markAsRead($notification_id, $user_id) {
        // Verificar se a notificação pertence ao usuário
        $check = $this->db->select('tbNotificacoes', [
            'idNotificacao' => $notification_id,
            'idUtilizador' => $user_id
        ]);
        
        if ($check->rowCount() === 0) {
            return ['success' => false, 'message' => 'Notificação não encontrada'];
        }
        
        if ($this->db->update('tbNotificacoes', ['lida' => true], ['idNotificacao' => $notification_id])) {
            return ['success' => true, 'message' => 'Notificação marcada como lida'];
        }
        
        return ['success' => false, 'message' => 'Erro ao marcar notificação'];
    }
    
    /**
     * Marcar todas as notificações como lidas
     */
    public function markAllAsRead($user_id) {
        if ($this->db->update('tbNotificacoes', ['lida' => true], ['idUtilizador' => $user_id])) {
            return ['success' => true, 'message' => 'Todas as notificações marcadas como lidas'];
        }
        
        return ['success' => false, 'message' => 'Erro ao marcar notificações'];
    }
    
    /**
     * Contar notificações não lidas
     */
    public function getUnreadCount($user_id) {
        $stmt = $this->db->select('tbNotificacoes', [
            'idUtilizador' => $user_id,
            'lida' => false
        ]);
        return $stmt->rowCount();
    }
    
    /**
     * Excluir notificação
     */
    public function deleteNotification($notification_id, $user_id) {
        // Verificar se a notificação pertence ao usuário
        $check = $this->db->select('tbNotificacoes', [
            'idNotificacao' => $notification_id,
            'idUtilizador' => $user_id
        ]);
        
        if ($check->rowCount() === 0) {
            return ['success' => false, 'message' => 'Notificação não encontrada'];
        }
        
        if ($this->db->delete('tbNotificacoes', ['idNotificacao' => $notification_id])) {
            return ['success' => true, 'message' => 'Notificação excluída com sucesso'];
        }
        
        return ['success' => false, 'message' => 'Erro ao excluir notificação'];
    }
    
    /**
     * Criar notificação de curtida
     */
    public function createLikeNotification($post_owner_id, $liker_name, $post_id) {
        $mensagem = "$liker_name curtiu seu post";
        $link = "index.php#post_$post_id";
        return $this->createNotification($post_owner_id, $mensagem, $link);
    }
    
    /**
     * Criar notificação de comentário
     */
    public function createCommentNotification($post_owner_id, $commenter_name, $post_id) {
        $mensagem = "$commenter_name comentou em seu post";
        $link = "index.php#post_$post_id";
        return $this->createNotification($post_owner_id, $mensagem, $link);
    }
    
    /**
     * Criar notificação de resposta
     */
    public function createAnswerNotification($question_owner_id, $answerer_name, $question_id) {
        $mensagem = "$answerer_name respondeu sua pergunta";
        $link = "question_view.php?id=$question_id";
        return $this->createNotification($question_owner_id, $mensagem, $link);
    }
    
    /**
     * Criar notificação de melhor resposta
     */
    public function createBestAnswerNotification($answerer_id, $question_title) {
        $mensagem = "Sua resposta foi marcada como a melhor em: $question_title";
        return $this->createNotification($answerer_id, $mensagem);
    }
    
    /**
     * Criar notificação de novo membro no projeto
     */
    public function createProjectMemberNotification($project_owner_id, $member_name, $project_title) {
        $mensagem = "$member_name entrou no seu projeto: $project_title";
        $link = "project_view.php?id="; // Seria necessário o ID do projeto
        return $this->createNotification($project_owner_id, $mensagem, $link);
    }
    
    /**
     * Criar notificação de novo seguidor (se implementado)
     */
    public function createFollowerNotification($user_id, $follower_name) {
        $mensagem = "$follower_name começou a seguir você";
        $link = "profile.php?id=$user_id";
        return $this->createNotification($user_id, $mensagem, $link);
    }
    
    /**
     * Obter notificações recentes (últimas 5)
     */
    public function getRecentNotifications($user_id) {
        $sql = "SELECT * FROM tbNotificacoes 
                WHERE idUtilizador = ? 
                ORDER BY data_criacao DESC 
                LIMIT 5";
        
        $stmt = $this->db->executeQuery($sql, [$user_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Limpar notificações antigas (mais de 30 dias)
     */
    public function cleanOldNotifications($user_id) {
        $sql = "DELETE FROM tbNotificacoes 
                WHERE idUtilizador = ? 
                AND data_criacao < DATE_SUB(NOW(), INTERVAL 30 DAY)";
        
        $stmt = $this->db->executeQuery($sql, [$user_id]);
        return $stmt->rowCount();
    }
}
?>
