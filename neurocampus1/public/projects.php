<?php
/**
 * Página de Projetos - NeuroCampus
 */

require_once __DIR__ . '/../shared/functions.php';
requireAuth(); // Proteger página

$page_title = 'Projetos';

// Processar criação de projeto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_project'])) {
    require_once __DIR__ . '/../modules/projects/project_functions.php';
    
    $project = new Project();
    $titulo = sanitizeInput($_POST['titulo'] ?? '');
    $descricao = sanitizeInput($_POST['descricao'] ?? '');
    
    $result = $project->createProject(getCurrentUserId(), $titulo, $descricao);
    
    $_SESSION['flash_message'] = $result['message'];
    $_SESSION['flash_type'] = $result['success'] ? 'success' : 'error';
    
    if ($result['success']) {
        redirect('projects.php');
    }
}

// Obter lista de projetos
require_once __DIR__ . '/../modules/projects/project_functions.php';
$project_obj = new Project();
$projects = $project_obj->getProjects(20);

// Processar busca
$search_query = $_GET['search'] ?? '';
if ($search_query) {
    $projects = $project_obj->searchProjects($search_query);
}
?>

<?php include __DIR__ . '/../shared/header.php'; ?>

<div class="py-4">
    <!-- Título da Página -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="bi bi-people me-2"></i>
            Projetos Colaborativos
        </h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createProjectModal">
            <i class="bi bi-plus-circle me-2"></i>
            Novo Projeto
        </button>
    </div>
    
    <!-- Barra de Busca e Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="">
                <div class="row align-items-end">
                    <div class="col-md-8">
                        <label for="search" class="form-label">Buscar Projetos</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Digite palavras-chave..." value="<?= htmlspecialchars($search_query) ?>">
                    </div>
                    <div class="col-md-4">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">Todos</option>
                            <option value="aberto">Abertos</option>
                            <option value="em_andamento">Em Andamento</option>
                            <option value="concluido">Concluídos</option>
                        </select>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-2"></i>Buscar
                        </button>
                        <a href="projects.php" class="btn btn-outline-secondary ms-2">
                            <i class="bi bi-arrow-clockwise me-2"></i>Limpar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Lista de Projetos -->
    <div class="row">
        <div class="col-lg-8">
            <?php if (empty($projects)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-people display-1 text-muted"></i>
                    <h4 class="mt-3">
                        <?= $search_query ? 'Nenhum projeto encontrado' : 'Nenhum projeto ainda' ?>
                    </h4>
                    <p class="text-muted">
                        <?= $search_query ? 'Tente outros termos de busca.' : 'Crie o primeiro projeto colaborativo!' ?>
                    </p>
                </div>
            <?php else: ?>
                <?php foreach ($projects as $project): ?>
                    <div class="card shadow-sm mb-3">
                        <div class="card-body">
                            <div class="row align-items-start">
                                <div class="col">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="mb-0">
                                            <a href="project_view.php?id=<?= $project['idProjeto'] ?>" class="text-decoration-none">
                                                <?= htmlspecialchars($project['titulo']) ?>
                                            </a>
                                        </h6>
                                        <span class="badge bg-<?= $project['estado'] == 'concluido' ? 'success' : ($project['estado'] == 'em_andamento' ? 'warning' : 'primary') ?>">
                                            <?= ucfirst(str_replace('_', ' ', $project['estado'])) ?>
                                        </span>
                                    </div>
                                    
                                    <p class="text-muted mb-3">
                                        <?= limitText($project['descricao'], 200) ?>
                                    </p>
                                    
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="d-flex align-items-center text-muted small">
                                            <img src="../assets/images/default-avatar.png" alt="Dono" 
                                                 class="rounded-circle me-2" width="24" height="24">
                                            <span><?= htmlspecialchars($project['dono_nome']) ?></span>
                                            <span class="mx-2">•</span>
                                            <span><?= formatDate($project['data_criacao']) ?></span>
                                        </div>
                                        
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="text-muted small">
                                                <i class="bi bi-people"></i> <?= $project['num_membros'] ?> membros
                                            </span>
                                            
                                            <?php 
                                            $is_member = $project_obj->isMember(getCurrentUserId(), $project['idProjeto']);
                                            $is_admin = $project_obj->isAdmin(getCurrentUserId(), $project['idProjeto']);
                                            ?>
                                            
                                            <?php if ($is_admin): ?>
                                                <a href="project_manage.php?id=<?= $project['idProjeto'] ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-gear"></i> Gerenciar
                                                </a>
                                            <?php elseif ($is_member): ?>
                                                <button class="btn btn-sm btn-success" disabled>
                                                    <i class="bi bi-check-circle"></i> Participando
                                                </button>
                                            <?php elseif ($project['estado'] == 'aberto'): ?>
                                                <form method="POST" action="../modules/projects/join.php" class="d-inline">
                                                    <input type="hidden" name="project_id" value="<?= $project['idProjeto'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        <i class="bi bi-plus-circle"></i> Participar
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                                    <i class="bi bi-lock"></i> Fechado
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Estatísticas -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title mb-3">Estatísticas</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total de Projetos</span>
                        <span class="badge bg-primary"><?= count($projects) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Projetos Abertos</span>
                        <span class="badge bg-success">
                            <?= count(array_filter($projects, fn($p) => $p['estado'] == 'aberto')) ?>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Em Andamento</span>
                        <span class="badge bg-warning">
                            <?= count(array_filter($projects, fn($p) => $p['estado'] == 'em_andamento')) ?>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Concluídos</span>
                        <span class="badge bg-secondary">
                            <?= count(array_filter($projects, fn($p) => $p['estado'] == 'concluido')) ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <!-- Categorias Populares -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title mb-3">Categorias Populares</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-secondary">web-development</span>
                        <span class="badge bg-secondary">mobile-app</span>
                        <span class="badge bg-secondary">machine-learning</span>
                        <span class="badge bg-secondary">iot</span>
                        <span class="badge bg-secondary">blockchain</span>
                        <span class="badge bg-secondary">game-dev</span>
                        <span class="badge bg-secondary">data-science</span>
                        <span class="badge bg-secondary">robotics</span>
                    </div>
                </div>
            </div>
            
            <!-- Meus Projetos -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="card-title mb-3">Meus Projetos</h6>
                    <?php 
                    $my_projects = $project_obj->getUserProjects(getCurrentUserId(), 3);
                    if (empty($my_projects)): 
                    ?>
                        <p class="text-muted small">Você não participa de nenhum projeto ainda.</p>
                    <?php else: ?>
                        <?php foreach ($my_projects as $my_project): ?>
                            <div class="mb-2">
                                <a href="project_view.php?id=<?= $my_project['idProjeto'] ?>" class="text-decoration-none small">
                                    <?= limitText($my_project['titulo'], 40) ?>
                                </a>
                                <div class="text-muted small">
                                    <span class="badge bg-<?= $my_project['funcao'] == 'admin' ? 'danger' : 'info' ?>">
                                        <?= $my_project['funcao'] == 'admin' ? 'Admin' : 'Membro' ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <a href="profile.php#projects" class="btn btn-sm btn-outline-primary mt-2">
                            Ver todos
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Novo Projeto -->
<div class="modal fade" id="createProjectModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Criar Novo Projeto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="create_project" value="1">
                    
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título do Projeto</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" 
                               placeholder="Dê um nome claro e descritivo..." required>
                        <div class="form-text">O título deve ser curto e fácil de entender.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição Detalhada</label>
                        <textarea class="form-control" id="descricao" name="descricao" rows="8" 
                                  placeholder="Descreva o projeto, objetivos, tecnologias necessárias..." required></textarea>
                        <div class="form-text">
                            Seja específico sobre os objetivos, tecnologias e habilidades necessárias.
                        </div>
                    </div>
                    
                    <!-- Dicas -->
                    <div class="alert alert-info">
                        <h6><i class="bi bi-lightbulb me-2"></i>Dicas para um bom projeto:</h6>
                        <ul class="mb-0 small">
                            <li>Defina objetivos claros e alcançáveis</li>
                            <li>Descreva as tecnologias e habilidades necessárias</li>
                            <li>Estabeleça prazos realistas</li>
                            <li>Pense na escalabilidade e manutenção</li>
                            <li>Considere a documentação necessária</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-rocket-takeoff me-2"></i>Criar Projeto
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>

<script>
// Auto-resize textarea
document.getElementById('descricao').addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = this.scrollHeight + 'px';
});

// Character counter for title
document.getElementById('titulo').addEventListener('input', function() {
    const maxLength = 255;
    const currentLength = this.value.length;
    
    if (currentLength > maxLength) {
        this.value = this.value.substring(0, maxLength);
    }
});
</script>
