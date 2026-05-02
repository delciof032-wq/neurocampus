<?php
/**
 * Página de Busca - NeuroCampus
 */

require_once __DIR__ . '/../shared/functions.php';
requireAuth(); // Proteger página

$page_title = 'Busca';

// Obter termo de busca
$search_query = sanitizeInput($_GET['q'] ?? '');
$search_type = sanitizeInput($_GET['type'] ?? 'all'); // all, posts, users, questions, projects

// Simulação de resultados de busca
$results = [];

if (!empty($search_query)) {
    // Simular busca em diferentes tipos de conteúdo
    switch ($search_type) {
        case 'posts':
            $results = [
                [
                    'type' => 'post',
                    'title' => 'Novo framework PHP lançado',
                    'content' => 'Comunidade discute as vantagens do novo framework PHP 8.3...',
                    'author' => 'João Silva',
                    'date' => date('Y-m-d H:i:s', strtotime('-1 day')),
                    'url' => 'index.php#post_123'
                ],
                [
                    'type' => 'post',
                    'title' => 'Dicas para estudantes de programação',
                    'content' => 'Separei 5 dicas essenciais para quem está começando a programar...',
                    'author' => 'Maria Santos',
                    'date' => date('Y-m-d H:i:s', strtotime('-3 days')),
                    'url' => 'index.php#post_456'
                ]
            ];
            break;
            
        case 'users':
            $results = [
                [
                    'type' => 'user',
                    'name' => 'Carlos Oliveira',
                    'course' => 'Engenharia de Software',
                    'skills' => 'PHP, JavaScript, React',
                    'reputation' => 1250,
                    'url' => 'profile.php?id=789'
                ],
                [
                    'type' => 'user',
                    'name' => 'Ana Costa',
                    'course' => 'Ciência da Computação',
                    'skills' => 'Python, Machine Learning, Data Science',
                    'reputation' => 980,
                    'url' => 'profile.php?id=101'
                ]
            ];
            break;
            
        case 'questions':
            $results = [
                [
                    'type' => 'question',
                    'title' => 'Como implementar autenticação JWT em PHP?',
                    'content' => 'Estou com dificuldades para implementar um sistema de autenticação...',
                    'author' => 'Pedro Martins',
                    'answers' => 5,
                    'date' => date('Y-m-d H:i:s', strtotime('-2 days')),
                    'url' => 'question_view.php?id=234'
                ],
                [
                    'type' => 'question',
                    'title' => 'Qual a diferença entre GET e POST?',
                    'content' => 'Sempre tive dúvida sobre quando usar cada método HTTP...',
                    'author' => 'Lucas Pereira',
                    'answers' => 3,
                    'date' => date('Y-m-d H:i:s', strtotime('-1 week')),
                    'url' => 'question_view.php?id=567'
                ]
            ];
            break;
            
        case 'projects':
            $results = [
                [
                    'type' => 'project',
                    'title' => 'Plataforma E-commerce para TCC',
                    'content' => 'Desenvolvendo uma plataforma de e-commerce usando Node.js e React...',
                    'owner' => 'Fernanda Lima',
                    'members' => 4,
                    'status' => 'em_andamento',
                    'url' => 'project_view.php?id=345'
                ],
                [
                    'type' => 'project',
                    'title' => 'Bot para Discord com Python',
                    'content' => 'Criando um bot automatizado para servidor Discord com Python e discord.py...',
                    'owner' => 'Ricardo Alves',
                    'members' => 2,
                    'status' => 'aberto',
                    'url' => 'project_view.php?id=678'
                ]
            ];
            break;
            
        default: // all
            $results = array_merge(
                [
                    [
                        'type' => 'post',
                        'title' => 'Novo framework PHP lançado',
                        'content' => 'Comunidade discute as vantagens do novo framework PHP 8.3...',
                        'author' => 'João Silva',
                        'date' => date('Y-m-d H:i:s', strtotime('-1 day')),
                        'url' => 'index.php#post_123'
                    ],
                    [
                        'type' => 'question',
                        'title' => 'Como implementar autenticação JWT em PHP?',
                        'content' => 'Estou com dificuldades para implementar um sistema de autenticação...',
                        'author' => 'Pedro Martins',
                        'answers' => 5,
                        'date' => date('Y-m-d H:i:s', strtotime('-2 days')),
                        'url' => 'question_view.php?id=234'
                    ],
                    [
                        'type' => 'user',
                        'name' => 'Carlos Oliveira',
                        'course' => 'Engenharia de Software',
                        'skills' => 'PHP, JavaScript, React',
                        'reputation' => 1250,
                        'url' => 'profile.php?id=789'
                    ],
                    [
                        'type' => 'project',
                        'title' => 'Plataforma E-commerce para TCC',
                        'content' => 'Desenvolvendo uma plataforma de e-commerce usando Node.js e React...',
                        'owner' => 'Fernanda Lima',
                        'members' => 4,
                        'status' => 'em_andamento',
                        'url' => 'project_view.php?id=345'
                    ]
                ]
            );
            break;
    }
}
?>

<?php include __DIR__ . '/../shared/header.php'; ?>

<div class="py-4">
    <!-- Título da Página -->
    <div class="text-center mb-5">
        <h1 class="h3 mb-3">
            <i class="bi bi-search me-2"></i>
            Buscar no NeuroCampus
        </h1>
        <p class="text-muted lead">
            Encontre posts, perguntas, projetos e usuários na comunidade acadêmica
        </p>
    </div>
    
    <!-- Formulário de Busca -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="input-group input-group-lg">
                            <input type="text" class="form-control" name="q" 
                                   placeholder="Digite sua busca..." 
                                   value="<?= htmlspecialchars($search_query) ?>" required>
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select form-select-lg" name="type">
                            <option value="all" <?= $search_type === 'all' ? 'selected' : '' ?>>Todos</option>
                            <option value="posts" <?= $search_type === 'posts' ? 'selected' : '' ?>>Posts</option>
                            <option value="questions" <?= $search_type === 'questions' ? 'selected' : '' ?>>Perguntas</option>
                            <option value="projects" <?= $search_type === 'projects' ? 'selected' : '' ?>>Projetos</option>
                            <option value="users" <?= $search_type === 'users' ? 'selected' : '' ?>>Usuários</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Resultados da Busca -->
    <?php if (!empty($search_query)): ?>
        <div class="mb-4">
            <h5 class="text-muted">
                Resultados para "<strong><?= htmlspecialchars($search_query) ?></strong>" 
                (<?= count($results) ?> encontrados)
            </h5>
        </div>
        
        <?php if (empty($results)): ?>
            <div class="text-center py-5">
                <i class="bi bi-search display-1 text-muted"></i>
                <h4 class="mt-3">Nenhum resultado encontrado</h4>
                <p class="text-muted">Tente outros termos ou verifique a ortografia.</p>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($results as $result): ?>
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <?php if ($result['type'] === 'post'): ?>
                                    <!-- Resultado de Post -->
                                    <div class="d-flex align-items-start mb-3">
                                        <img src="../assets/images/default-avatar.png" alt="Autor" 
                                             class="rounded-circle me-3" width="40" height="40">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <a href="<?= $result['url'] ?>" class="text-decoration-none">
                                                    <?= htmlspecialchars($result['title']) ?>
                                                </a>
                                            </h6>
                                            <small class="text-muted">
                                                Por <?= htmlspecialchars($result['author']) ?> • 
                                                <?= formatDate($result['date']) ?>
                                            </small>
                                        </div>
                                    </div>
                                    <p class="card-text mb-2">
                                        <?= limitText($result['content'], 120) ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-primary">Post</span>
                                        <a href="<?= $result['url'] ?>" class="btn btn-sm btn-outline-primary">
                                            Ler mais
                                        </a>
                                    </div>
                                    
                                <?php elseif ($result['type'] === 'question'): ?>
                                    <!-- Resultado de Pergunta -->
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h6 class="mb-1">
                                                <a href="<?= $result['url'] ?>" class="text-decoration-none">
                                                    <?= htmlspecialchars($result['title']) ?>
                                                </a>
                                            </h6>
                                            <small class="text-muted">
                                                Por <?= htmlspecialchars($result['author']) ?> • 
                                                <?= formatDate($result['date']) ?> • 
                                                <?= $result['answers'] ?> respostas
                                            </small>
                                        </div>
                                        <span class="badge bg-warning">Pergunta</span>
                                    </div>
                                    <p class="card-text mb-2">
                                        <?= limitText($result['content'], 120) ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="<?= $result['url'] ?>" class="btn btn-sm btn-outline-warning">
                                            Ver resposta
                                        </a>
                                    </div>
                                    
                                <?php elseif ($result['type'] === 'user'): ?>
                                    <!-- Resultado de Usuário -->
                                    <div class="d-flex align-items-center mb-3">
                                        <img src="../assets/images/default-avatar.png" alt="Avatar" 
                                             class="rounded-circle me-3" width="60" height="60">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">
                                                <a href="<?= $result['url'] ?>" class="text-decoration-none">
                                                    <?= htmlspecialchars($result['name']) ?>
                                                </a>
                                            </h6>
                                            <small class="text-muted"><?= htmlspecialchars($result['course']) ?></small>
                                            <div class="mt-2">
                                                <span class="badge bg-info me-1"><?= count(explode(', ', $result['skills'])) ?> skills</span>
                                                <span class="badge bg-success"><?= $result['reputation'] ?> pontos</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-muted small">
                                        Reputação: <?= $result['reputation'] ?> • 
                                        Skills: <?= htmlspecialchars($result['skills']) ?>
                                    </div>
                                    
                                <?php elseif ($result['type'] === 'project'): ?>
                                    <!-- Resultado de Projeto -->
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h6 class="mb-1">
                                                <a href="<?= $result['url'] ?>" class="text-decoration-none">
                                                    <?= htmlspecialchars($result['title']) ?>
                                                </a>
                                            </h6>
                                            <small class="text-muted">
                                                Por <?= htmlspecialchars($result['owner']) ?> • 
                                                <?= formatDate($result['date']) ?>
                                            </small>
                                        </div>
                                        <span class="badge bg-<?= getProjectStatusColor($result['status']) ?>">
                                            <?= getProjectStatusName($result['status']) ?>
                                        </span>
                                    </div>
                                    <p class="card-text mb-2">
                                        <?= limitText($result['content'], 120) ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            <i class="bi bi-people me-1"></i>
                                            <?= $result['members'] ?> membros
                                        </small>
                                        <a href="<?= $result['url'] ?>" class="btn btn-sm btn-outline-primary">
                                            Ver projeto
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Paginação -->
            <nav class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">Anterior</a>
                    </li>
                    <li class="page-item active">
                        <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">2</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">3</a>
                    </li>
                    <li class="page-item">
                        <a class="page-link" href="#">Próximo</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    <?php else: ?>
        <!-- Busca Rápida -->
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-sm mb-3">
                    <div class="card-body text-center">
                        <i class="bi bi-clock-history display-4 text-primary mb-3"></i>
                        <h5>Buscas Recentes</h5>
                        <p class="text-muted">Suas últimas buscas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm mb-3">
                    <div class="card-body text-center">
                        <i class="bi bi-trending-up display-4 text-success mb-3"></i>
                        <h5>Trending Topics</h5>
                        <p class="text-muted">Tópicos populares</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sugestões de Busca -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="bi bi-lightbulb me-2"></i>
                    Sugestões de Busca
                </h5>
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-primary mb-3">Tópicos Populares</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="search.php?q=PHP&type=all" class="badge bg-light text-dark text-decoration-none">PHP</a>
                            <a href="search.php?q=JavaScript&type=all" class="badge bg-light text-dark text-decoration-none">JavaScript</a>
                            <a href="search.php?q=React&type=all" class="badge bg-light text-dark text-decoration-none">React</a>
                            <a href="search.php?q=Python&type=all" class="badge bg-light text-dark text-decoration-none">Python</a>
                            <a href="search.php?q=Machine%20Learning&type=all" class="badge bg-light text-dark text-decoration-none">Machine Learning</a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-success mb-3">Categorias</h6>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="search.php?q=estágio&type=all" class="badge bg-primary text-decoration-none">Estágio</a>
                            <a href="search.php?q=TCC&type=all" class="badge bg-primary text-decoration-none">TCC</a>
                            <a href="search.php?q=projetos&type=all" class="badge bg-primary text-decoration-none">Projetos</a>
                            <a href="search.php?q=desenvolvimento&type=all" class="badge bg-primary text-decoration-none">Desenvolvimento</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>

<?php
/**
 * Funções auxiliares para busca
 */
function getProjectStatusColor($status) {
    $colors = [
        'aberto' => 'success',
        'em_andamento' => 'warning',
        'concluido' => 'secondary',
        'cancelado' => 'danger'
    ];
    
    return $colors[$status] ?? 'secondary';
}

function getProjectStatusName($status) {
    $names = [
        'aberto' => 'Aberto',
        'em_andamento' => 'Em Andamento',
        'concluido' => 'Concluído',
        'cancelado' => 'Cancelado'
    ];
    
    return $names[$status] ?? 'Desconhecido';
}
?>

<script>
// Auto-focus no campo de busca
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="q"]');
    if (searchInput) {
        searchInput.focus();
    }
    
    // Salvar buscas recentes no localStorage
    const searchForm = document.querySelector('form');
    searchForm.addEventListener('submit', function() {
        const searchTerm = searchInput.value.trim();
        if (searchTerm) {
            let recentSearches = JSON.parse(localStorage.getItem('neurocampus_recent_searches') || '[]');
            recentSearches = recentSearches.filter(term => term !== searchTerm);
            recentSearches.unshift(searchTerm);
            recentSearches = recentSearches.slice(0, 10); // Manter apenas 10 buscas
            localStorage.setItem('neurocampus_recent_searches', JSON.stringify(recentSearches));
        }
    });
    
    // Destacar termo buscado nos resultados
    if (window.location.search.includes('q=')) {
        const urlParams = new URLSearchParams(window.location.search);
        const searchQuery = urlParams.get('q').toLowerCase();
        
        document.querySelectorAll('.card-text').forEach(element => {
            const text = element.textContent.toLowerCase();
            if (text.includes(searchQuery)) {
                const regex = new RegExp(`(${searchQuery})`, 'gi');
                element.innerHTML = element.textContent.replace(regex, '<mark>$1</mark>');
            }
        });
    }
});
</script>
