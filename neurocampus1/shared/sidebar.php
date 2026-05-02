<?php
/**
 * Sidebar Compartilhado - NeuroCampus
 * Menu de navegação lateral para usuários logados
 */

require_once __DIR__ . '/functions.php';

// Verificar se usuário está logado
if (!isLoggedIn()) {
    return;
}
?>

<div class="d-flex flex-column flex-shrink-0 p-3 text-dark bg-light" style="height: 100vh;">
    <!-- Menu Principal -->
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="../public/index.php" class="nav-link text-dark <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
                <i class="bi bi-house-door me-2"></i>
                Feed
            </a>
        </li>
        
        <li class="nav-item">
            <a href="../public/questions.php" class="nav-link text-dark <?= basename($_SERVER['PHP_SELF']) == 'questions.php' ? 'active' : '' ?>">
                <i class="bi bi-question-circle me-2"></i>
                Perguntas
            </a>
        </li>
        
        <li class="nav-item">
            <a href="../public/projects.php" class="nav-link text-dark <?= basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i>
                Projetos
            </a>
        </li>
        
        <li class="nav-item">
            <a href="../public/profile.php" class="nav-link text-dark <?= basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : '' ?>">
                <i class="bi bi-person me-2"></i>
                Meu Perfil
            </a>
        </li>
        
        <li class="nav-item">
            <a href="../public/notifications.php" class="nav-link text-dark <?= basename($_SERVER['PHP_SELF']) == 'notifications.php' ? 'active' : '' ?>">
                <i class="bi bi-bell me-2"></i>
                Notificações
            </a>
        </li>
    </ul>
    
    <hr>
    
    <!-- Menu Secundário -->
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="../public/opportunities.php" class="nav-link text-dark">
                <i class="bi bi-briefcase me-2"></i>
                Oportunidades
            </a>
        </li>
        
        <li class="nav-item">
            <a href="../public/ranking.php" class="nav-link text-dark">
                <i class="bi bi-trophy me-2"></i>
                Ranking
            </a>
        </li>
        
        <li class="nav-item">
            <a href="../public/search.php" class="nav-link text-dark">
                <i class="bi bi-search me-2"></i>
                Buscar
            </a>
        </li>
    </ul>
    
    <hr>
    
    <!-- Informações do Usuário -->
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="../assets/images/default-avatar.png" alt="Perfil" width="32" height="32" class="rounded-circle me-2">
            <strong><?= getCurrentUserName() ?></strong>
        </a>
        
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="../public/profile.php">Perfil</a></li>
            <li><a class="dropdown-item" href="../public/settings.php">Configurações</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="../modules/auth/logout.php">Sair</a></li>
        </ul>
    </div>
    
    <!-- Estatísticas Rápidas -->
    <div class="mt-4 p-3 bg-white rounded shadow-sm">
        <h6 class="text-muted mb-3">Minhas Atividades</h6>
        <?php
        // Obter estatísticas do usuário
        require_once __DIR__ . '/../modules/users/user_functions.php';
        require_once __DIR__ . '/../modules/posts/post_functions.php';
        require_once __DIR__ . '/../modules/questions/question_functions.php';
        
        $user = new User();
        $post = new Post();
        $question = new Question();
        
        $user_id = getCurrentUserId();
        $reputation = $user->getReputation($user_id);
        $user_posts = $post->getUserPosts($user_id, 1);
        $user_questions = $question->getUserQuestions($user_id, 1);
        ?>
        
        <div class="d-flex justify-content-between align-items-center mb-2">
            <small class="text-muted">Reputação</small>
            <span class="badge bg-primary"><?= $reputation['pontos'] ?? 0 ?></span>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mb-2">
            <small class="text-muted">Nível</small>
            <span class="badge bg-success"><?= $reputation['nivel'] ?? 'Iniciante' ?></span>
        </div>
        
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">Posts</small>
            <span class="badge bg-info"><?= count($user_posts) ?></span>
        </div>
    </div>
</div>

<!-- Script para mobile menu toggle -->
<script>
// Mobile menu functionality
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const sidebarToggle = document.querySelector('.navbar-toggler');
    
    if (window.innerWidth < 768) {
        sidebar.classList.add('d-none');
    }
    
    window.addEventListener('resize', function() {
        if (window.innerWidth < 768) {
            sidebar.classList.add('d-none');
        } else {
            sidebar.classList.remove('d-none');
        }
    });
});
</script>
