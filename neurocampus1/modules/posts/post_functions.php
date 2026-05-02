<?php
/**
 * Módulo de Posts - NeuroCampus
 * Gerencia posts, curtidas e comentários do feed
 */

require_once __DIR__ . '/../../config/database.php';

class Post {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database;
        $this->db->getConnection();
    }
    
    /**
     * Criar novo post
     */
    public function createPost($user_id, $conteudo, $imagem = null) {
        if (empty($conteudo)) {
            return ['success' => false, 'message' => 'O conteúdo do post não pode estar vazio'];
        }
        
        $data = [
            'idUtilizador' => $user_id,
            'conteudo' => sanitizeInput($conteudo),
            'imagem' => $imagem ? sanitizeInput($imagem) : null
        ];
        
        if ($this->db->insert('tbPosts', $data)) {
            // Adicionar pontos de reputação
            require_once __DIR__ . '/../users/user_functions.php';
            $user = new User();
            $user->updateReputation($user_id, 5);
            
            return ['success' => true, 'message' => 'Post publicado com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao publicar post'];
    }
    
    /**
     * Obter posts do feed
     */
    public function getPosts($limit = 20, $offset = 0) {
        $sql = "SELECT p.*, u.nome, u.foto_perfil,
                (SELECT COUNT(*) FROM tbCurtidas WHERE idPost = p.idPost) as curtidas,
                (SELECT COUNT(*) FROM tbComentarios WHERE idPost = p.idPost) as comentarios
                FROM tbPosts p 
                JOIN tbUtilizadores u ON p.idUtilizador = u.idUtilizador 
                ORDER BY p.data_criacao DESC 
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->executeQuery($sql, [$limit, $offset]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obter posts de um usuário específico
     */
    public function getUserPosts($user_id, $limit = 10) {
        $sql = "SELECT p.*, u.nome, u.foto_perfil,
                (SELECT COUNT(*) FROM tbCurtidas WHERE idPost = p.idPost) as curtidas,
                (SELECT COUNT(*) FROM tbComentarios WHERE idPost = p.idPost) as comentarios
                FROM tbPosts p 
                JOIN tbUtilizadores u ON p.idUtilizador = u.idUtilizador 
                WHERE p.idUtilizador = ?
                ORDER BY p.data_criacao DESC 
                LIMIT ?";
        
        $stmt = $this->db->executeQuery($sql, [$user_id, $limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Curtir/descurtir post
     */
    public function toggleLike($user_id, $post_id) {
        // Verificar se já curtiu
        $check = $this->db->select('tbCurtidas', [
            'idUtilizador' => $user_id,
            'idPost' => $post_id
        ]);
        
        if ($check->rowCount() > 0) {
            // Remover curtida
            $this->db->delete('tbCurtidas', [
                'idUtilizador' => $user_id,
                'idPost' => $post_id
            ]);
            return ['success' => true, 'action' => 'unliked', 'message' => 'Curtida removida'];
        } else {
            // Adicionar curtida
            $this->db->insert('tbCurtidas', [
                'idUtilizador' => $user_id,
                'idPost' => $post_id
            ]);
            
            // Adicionar pontos ao autor do post
            $post = $this->db->select('tbPosts', ['idPost' => $post_id])->fetch();
            require_once __DIR__ . '/../users/user_functions.php';
            $user = new User();
            $user->updateReputation($post['idUtilizador'], 2);
            
            return ['success' => true, 'action' => 'liked', 'message' => 'Post curtido!'];
        }
    }
    
    /**
     * Verificar se usuário curtiu o post
     */
    public function isLiked($user_id, $post_id) {
        $check = $this->db->select('tbCurtidas', [
            'idUtilizador' => $user_id,
            'idPost' => $post_id
        ]);
        return $check->rowCount() > 0;
    }
    
    /**
     * Adicionar comentário
     */
    public function addComment($user_id, $post_id, $conteudo) {
        if (empty($conteudo)) {
            return ['success' => false, 'message' => 'O comentário não pode estar vazio'];
        }
        
        $data = [
            'idPost' => $post_id,
            'idUtilizador' => $user_id,
            'conteudo' => sanitizeInput($conteudo)
        ];
        
        if ($this->db->insert('tbComentarios', $data)) {
            // Adicionar pontos de reputação
            require_once __DIR__ . '/../users/user_functions.php';
            $user = new User();
            $user->updateReputation($user_id, 3);
            
            return ['success' => true, 'message' => 'Comentário adicionado com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao adicionar comentário'];
    }
    
    /**
     * Obter comentários de um post
     */
    public function getComments($post_id) {
        $sql = "SELECT c.*, u.nome, u.foto_perfil 
                FROM tbComentarios c 
                JOIN tbUtilizadores u ON c.idUtilizador = u.idUtilizador 
                WHERE c.idPost = ? 
                ORDER BY c.data_criacao ASC";
        
        $stmt = $this->db->executeQuery($sql, [$post_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Excluir post
     */
    public function deletePost($user_id, $post_id) {
        // Verificar se o usuário é o dono do post
        $post = $this->db->select('tbPosts', [
            'idPost' => $post_id,
            'idUtilizador' => $user_id
        ]);
        
        if ($post->rowCount() === 0) {
            return ['success' => false, 'message' => 'Você não tem permissão para excluir este post'];
        }
        
        // Excluir curtidas e comentários primeiro (cascade)
        if ($this->db->delete('tbPosts', ['idPost' => $post_id])) {
            return ['success' => true, 'message' => 'Post excluído com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao excluir post'];
    }
    
    /**
     * Obter post específico
     */
    public function getPost($post_id) {
        $sql = "SELECT p.*, u.nome, u.foto_perfil 
                FROM tbPosts p 
                JOIN tbUtilizadores u ON p.idUtilizador = u.idUtilizador 
                WHERE p.idPost = ?";
        
        $stmt = $this->db->executeQuery($sql, [$post_id]);
        return $stmt->fetch();
    }
}
?>
