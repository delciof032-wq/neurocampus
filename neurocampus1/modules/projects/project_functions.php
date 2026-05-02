<?php
/**
 * Módulo de Projetos - NeuroCampus
 * Gerencia projetos colaborativos e membros
 */

require_once __DIR__ . '/../../config/database.php';

class Project {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database;
        $this->db->getConnection();
    }
    
    /**
     * Criar novo projeto
     */
    public function createProject($owner_id, $titulo, $descricao) {
        if (empty($titulo) || empty($descricao)) {
            return ['success' => false, 'message' => 'Título e descrição são obrigatórios'];
        }
        
        $data = [
            'idDono' => $owner_id,
            'titulo' => sanitizeInput($titulo),
            'descricao' => sanitizeInput($descricao),
            'estado' => 'aberto'
        ];
        
        if ($this->db->insert('tbProjetos', $data)) {
            $project_id = $this->db->lastInsertId();
            
            // Adicionar o dono como membro admin
            $this->db->insert('tbMembrosProjeto', [
                'idProjeto' => $project_id,
                'idUtilizador' => $owner_id,
                'funcao' => 'admin'
            ]);
            
            return ['success' => true, 'message' => 'Projeto criado com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao criar projeto'];
    }
    
    /**
     * Obter lista de projetos
     */
    public function getProjects($limit = 20, $offset = 0) {
        $sql = "SELECT p.*, u.nome as dono_nome, u.foto_perfil as dono_foto,
                (SELECT COUNT(*) FROM tbMembrosProjeto WHERE idProjeto = p.idProjeto) as num_membros
                FROM tbProjetos p 
                JOIN tbUtilizadores u ON p.idDono = u.idUtilizador 
                ORDER BY p.data_criacao DESC 
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->executeQuery($sql, [$limit, $offset]);
        return $stmt->fetchAll();
    }
    
    /**
     * Obter projeto específico
     */
    public function getProject($project_id) {
        $sql = "SELECT p.*, u.nome as dono_nome, u.foto_perfil as dono_foto
                FROM tbProjetos p 
                JOIN tbUtilizadores u ON p.idDono = u.idUtilizador 
                WHERE p.idProjeto = ?";
        
        $stmt = $this->db->executeQuery($sql, [$project_id]);
        return $stmt->fetch();
    }
    
    /**
     * Participar de um projeto
     */
    public function joinProject($user_id, $project_id) {
        // Verificar se projeto está aberto
        $project = $this->db->select('tbProjetos', ['idProjeto' => $project_id])->fetch();
        
        if (!$project || $project['estado'] !== 'aberto') {
            return ['success' => false, 'message' => 'Este projeto não está aberto para participação'];
        }
        
        // Verificar se já é membro
        $check = $this->db->select('tbMembrosProjeto', [
            'idProjeto' => $project_id,
            'idUtilizador' => $user_id
        ]);
        
        if ($check->rowCount() > 0) {
            return ['success' => false, 'message' => 'Você já é membro deste projeto'];
        }
        
        // Adicionar como membro
        $data = [
            'idProjeto' => $project_id,
            'idUtilizador' => $user_id,
            'funcao' => 'membro'
        ];
        
        if ($this->db->insert('tbMembrosProjeto', $data)) {
            return ['success' => true, 'message' => 'Você entrou no projeto com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao entrar no projeto'];
    }
    
    /**
     * Sair de um projeto
     */
    public function leaveProject($user_id, $project_id) {
        // Verificar se é membro
        $member = $this->db->select('tbMembrosProjeto', [
            'idProjeto' => $project_id,
            'idUtilizador' => $user_id
        ])->fetch();
        
        if (!$member) {
            return ['success' => false, 'message' => 'Você não é membro deste projeto'];
        }
        
        // Não permitir que o dono saia
        $project = $this->db->select('tbProjetos', ['idProjeto' => $project_id])->fetch();
        if ($project['idDono'] == $user_id) {
            return ['success' => false, 'message' => 'O dono do projeto não pode sair'];
        }
        
        if ($this->db->delete('tbMembrosProjeto', [
            'idProjeto' => $project_id,
            'idUtilizador' => $user_id
        ])) {
            return ['success' => true, 'message' => 'Você saiu do projeto com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao sair do projeto'];
    }
    
    /**
     * Obter membros de um projeto
     */
    public function getProjectMembers($project_id) {
        $sql = "SELECT mp.*, u.nome, u.foto_perfil, u.curso
                FROM tbMembrosProjeto mp 
                JOIN tbUtilizadores u ON mp.idUtilizador = u.idUtilizador 
                WHERE mp.idProjeto = ? 
                ORDER BY mp.funcao DESC, u.nome ASC";
        
        $stmt = $this->db->executeQuery($sql, [$project_id]);
        return $stmt->fetchAll();
    }
    
    /**
     * Verificar se usuário é membro
     */
    public function isMember($user_id, $project_id) {
        $check = $this->db->select('tbMembrosProjeto', [
            'idProjeto' => $project_id,
            'idUtilizador' => $user_id
        ]);
        return $check->rowCount() > 0;
    }
    
    /**
     * Verificar se usuário é admin
     */
    public function isAdmin($user_id, $project_id) {
        $check = $this->db->select('tbMembrosProjeto', [
            'idProjeto' => $project_id,
            'idUtilizador' => $user_id,
            'funcao' => 'admin'
        ]);
        return $check->rowCount() > 0;
    }
    
    /**
     * Atualizar estado do projeto
     */
    public function updateProjectStatus($project_id, $status, $user_id) {
        // Verificar se é admin
        if (!$this->isAdmin($user_id, $project_id)) {
            return ['success' => false, 'message' => 'Você não tem permissão para alterar o estado do projeto'];
        }
        
        $valid_statuses = ['aberto', 'em_andamento', 'concluido'];
        if (!in_array($status, $valid_statuses)) {
            return ['success' => false, 'message' => 'Estado inválido'];
        }
        
        if ($this->db->update('tbProjetos', ['estado' => $status], ['idProjeto' => $project_id])) {
            return ['success' => true, 'message' => 'Estado do projeto atualizado!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao atualizar estado'];
    }
    
    /**
     * Obter projetos do usuário
     */
    public function getUserProjects($user_id, $limit = 10) {
        $sql = "SELECT p.*, u.nome as dono_nome, mp.funcao
                FROM tbProjetos p 
                JOIN tbMembrosProjeto mp ON p.idProjeto = mp.idProjeto
                JOIN tbUtilizadores u ON p.idDono = u.idUtilizador 
                WHERE mp.idUtilizador = ? 
                ORDER BY p.data_criacao DESC 
                LIMIT ?";
        
        $stmt = $this->db->executeQuery($sql, [$user_id, $limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Buscar projetos
     */
    public function searchProjects($query) {
        $sql = "SELECT p.*, u.nome as dono_nome, u.foto_perfil as dono_foto,
                (SELECT COUNT(*) FROM tbMembrosProjeto WHERE idProjeto = p.idProjeto) as num_membros
                FROM tbProjetos p 
                JOIN tbUtilizadores u ON p.idDono = u.idUtilizador 
                WHERE p.titulo LIKE ? OR p.descricao LIKE ? 
                ORDER BY p.data_criacao DESC 
                LIMIT 20";
        
        $search_term = "%" . sanitizeInput($query) . "%";
        $stmt = $this->db->executeQuery($sql, [$search_term, $search_term]);
        return $stmt->fetchAll();
    }
    
    /**
     * Remover membro do projeto (apenas admin)
     */
    public function removeMember($project_id, $member_id, $admin_id) {
        // Verificar se é admin
        if (!$this->isAdmin($admin_id, $project_id)) {
            return ['success' => false, 'message' => 'Você não tem permissão para remover membros'];
        }
        
        // Não permitir remover o dono
        $project = $this->db->select('tbProjetos', ['idProjeto' => $project_id])->fetch();
        if ($project['idDono'] == $member_id) {
            return ['success' => false, 'message' => 'Não é possível remover o dono do projeto'];
        }
        
        if ($this->db->delete('tbMembrosProjeto', [
            'idProjeto' => $project_id,
            'idUtilizador' => $member_id
        ])) {
            return ['success' => true, 'message' => 'Membro removido com sucesso!'];
        }
        
        return ['success' => false, 'message' => 'Erro ao remover membro'];
    }
}
?>
