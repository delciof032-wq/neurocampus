<?php
/**
 * Página de Perfil - NeuroCampus
 */

require_once __DIR__ . '/../shared/functions.php';
requireAuth(); // Proteger página

$page_title = 'Meu Perfil';

// Obter ID do usuário (se não especificado, usa o usuário logado)
$user_id = $_GET['id'] ?? getCurrentUserId();
$is_own_profile = $user_id == getCurrentUserId();

// Processar atualização de perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $is_own_profile && isset($_POST['update_profile'])) {
    require_once __DIR__ . '/../modules/users/user_functions.php';
    
    $user = new User();
    $data = [];
    
    if (!empty($_POST['nome'])) {
        $data['nome'] = sanitizeInput($_POST['nome']);
    }
    if (!empty($_POST['biografia'])) {
        $data['biografia'] = sanitizeInput($_POST['biografia']);
    }
    if (!empty($_POST['curso'])) {
        $data['curso'] = sanitizeInput($_POST['curso']);
    }
    
    // Processar upload de foto de perfil
    if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
        $upload_result = uploadImage($_FILES['foto_perfil'], '../assets/images/profiles');
        if ($upload_result['success']) {
            $data['foto_perfil'] = $upload_result['filename'];
        }
    }
    
    $result = $user->updateProfile(getCurrentUserId(), $data);
    
    $_SESSION['flash_message'] = $result['message'];
    $_SESSION['flash_type'] = $result['success'] ? 'success' : 'error';
    
    if ($result['success']) {
        redirect('profile.php');
    }
}

// Obter informações do usuário
require_once __DIR__ . '/../modules/users/user_functions.php';
require_once __DIR__ . '/../modules/posts/post_functions.php';
require_once __DIR__ . '/../modules/questions/question_functions.php';
require_once __DIR__ . '/../modules/projects/project_functions.php';

$user_obj = new User();
$post_obj = new Post();
$question_obj = new Question();
$project_obj = new Project();

$profile_user = $user_obj->getProfile($user_id);
$user_posts = $post_obj->getUserPosts($user_id, 5);
$user_questions = $question_obj->getUserQuestions($user_id, 5);
$user_projects = $project_obj->getUserProjects($user_id, 5);
$user_skills = $user_obj->getUserSkills($user_id);
$user_reputation = $user_obj->getReputation($user_id);
$all_skills = $user_obj->getAllSkills();

if (!$profile_user) {
    $_SESSION['flash_message'] = 'Usuário não encontrado';
    $_SESSION['flash_type'] = 'error';
    redirect('index.php');
}
?>

<?php include __DIR__ . '/../shared/header.php'; ?>

<div class="py-4">
    <!-- Cabeçalho do Perfil -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    <img src="<?= $profile_user['foto_perfil'] ? '../assets/images/profiles/' . $profile_user['foto_perfil'] : '../assets/images/default-avatar.png' ?>" 
                         alt="Foto de Perfil" class="rounded-circle mb-3" width="150" height="150">
                    
                    <?php if ($is_own_profile): ?>
                        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="bi bi-camera"></i> Alterar foto
                        </button>
                    <?php endif; ?>
                </div>
                
                <div class="col-md-6">
                    <h2 class="mb-1"><?= htmlspecialchars($profile_user['nome']) ?></h2>
                    <p class="text-muted mb-2">
                        <i class="bi bi-book me-1"></i>
                        <?= htmlspecialchars($profile_user['curso'] ?: 'Curso não informado') ?>
                    </p>
                    
                    <?php if ($profile_user['biografia']): ?>
                        <p class="mb-3"><?= nl2br(htmlspecialchars($profile_user['biografia'])) ?></p>
                    <?php endif; ?>
                    
                    <!-- Estatísticas -->
                    <div class="row text-center">
                        <div class="col-3">
                            <div class="fw-bold"><?= count($user_posts) ?></div>
                            <small class="text-muted">Posts</small>
                        </div>
                        <div class="col-3">
                            <div class="fw-bold"><?= count($user_questions) ?></div>
                            <small class="text-muted">Perguntas</small>
                        </div>
                        <div class="col-3">
                            <div class="fw-bold"><?= count($user_projects) ?></div>
                            <small class="text-muted">Projetos</small>
                        </div>
                        <div class="col-3">
                            <div class="fw-bold"><?= $user_reputation['pontos'] ?? 0 ?></div>
                            <small class="text-muted">Pontos</small>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3 text-center">
                    <!-- Reputação -->
                    <div class="mb-3">
                        <div class="badge bg-success fs-6">
                            <i class="bi bi-trophy me-1"></i>
                            <?= $user_reputation['nivel'] ?? 'Iniciante' ?>
                        </div>
                    </div>
                    
                    <?php if ($is_own_profile): ?>
                        <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                            <i class="bi bi-pencil me-2"></i>Editar Perfil
                        </button>
                    <?php else: ?>
                        <button class="btn btn-outline-primary w-100 mb-2" disabled>
                            <i class="bi bi-person-plus me-2"></i>Seguir
                        </button>
                    <?php endif; ?>
                    
                    <button class="btn btn-outline-secondary w-100" disabled>
                        <i class="bi bi-envelope me-2"></i>Mensagem
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Abas do Perfil -->
    <ul class="nav nav-tabs mb-4" id="profileTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="posts-tab" data-bs-toggle="tab" data-bs-target="#posts" type="button">
                <i class="bi bi-chat-square-text me-2"></i>Posts
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="questions-tab" data-bs-toggle="tab" data-bs-target="#questions" type="button">
                <i class="bi bi-question-circle me-2"></i>Perguntas
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="projects-tab" data-bs-toggle="tab" data-bs-target="#projects" type="button">
                <i class="bi bi-people me-2"></i>Projetos
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="skills-tab" data-bs-toggle="tab" data-bs-target="#skills" type="button">
                <i class="bi bi-star me-2"></i>Skills
            </button>
        </li>
    </ul>
    
    <!-- Conteúdo das Abas -->
    <div class="tab-content" id="profileTabContent">
        <!-- Posts -->
        <div class="tab-pane fade show active" id="posts" role="tabpanel">
            <?php if (empty($user_posts)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-chat-square-text display-1 text-muted"></i>
                    <h4 class="mt-3">Nenhum post ainda</h4>
                    <p class="text-muted"><?= $is_own_profile ? 'Comece a compartilhar suas ideias!' : 'Este usuário ainda não postou nada.' ?></p>
                </div>
            <?php else: ?>
                <?php foreach ($user_posts as $post): ?>
                    <div class="card shadow-sm mb-3">
                        <div class="card-body">
                            <p class="mb-2"><?= nl2br(htmlspecialchars($post['conteudo'])) ?></p>
                            <small class="text-muted">
                                <i class="bi bi-heart"></i> <?= $post['curtidas'] ?> · 
                                <i class="bi bi-chat"></i> <?= $post['comentarios'] ?> · 
                                <?= formatDate($post['data_criacao']) ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Perguntas -->
        <div class="tab-pane fade" id="questions" role="tabpanel">
            <?php if (empty($user_questions)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-question-circle display-1 text-muted"></i>
                    <h4 class="mt-3">Nenhuma pergunta ainda</h4>
                    <p class="text-muted"><?= $is_own_profile ? 'Faça perguntas e ajude a comunidade!' : 'Este usuário ainda não fez perguntas.' ?></p>
                </div>
            <?php else: ?>
                <?php foreach ($user_questions as $question): ?>
                    <div class="card shadow-sm mb-3">
                        <div class="card-body">
                            <h6 class="mb-2">
                                <a href="question_view.php?id=<?= $question['idPergunta'] ?>" class="text-decoration-none">
                                    <?= htmlspecialchars($question['titulo']) ?>
                                </a>
                            </h6>
                            <p class="mb-2 text-muted"><?= limitText($question['conteudo'], 150) ?></p>
                            <small class="text-muted">
                                <i class="bi bi-chat"></i> <?= $question['num_respostas'] ?> respostas · 
                                <?= formatDate($question['data_criacao']) ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Projetos -->
        <div class="tab-pane fade" id="projects" role="tabpanel">
            <?php if (empty($user_projects)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-people display-1 text-muted"></i>
                    <h4 class="mt-3">Nenhum projeto ainda</h4>
                    <p class="text-muted"><?= $is_own_profile ? 'Crie ou participe de projetos colaborativos!' : 'Este usuário não participa de projetos.' ?></p>
                </div>
            <?php else: ?>
                <?php foreach ($user_projects as $project): ?>
                    <div class="card shadow-sm mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-2">
                                        <a href="project_view.php?id=<?= $project['idProjeto'] ?>" class="text-decoration-none">
                                            <?= htmlspecialchars($project['titulo']) ?>
                                        </a>
                                    </h6>
                                    <p class="mb-2 text-muted"><?= limitText($project['descricao'], 150) ?></p>
                                </div>
                                <span class="badge bg-<?= $project['estado'] == 'concluido' ? 'success' : ($project['estado'] == 'em_andamento' ? 'warning' : 'primary') ?>">
                                    <?= ucfirst(str_replace('_', ' ', $project['estado'])) ?>
                                </span>
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-person"></i> <?= $project['funcao'] == 'admin' ? 'Administrador' : 'Membro' ?> · 
                                <?= formatDate($project['data_criacao']) ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- Skills -->
        <div class="tab-pane fade" id="skills" role="tabpanel">
            <?php if ($is_own_profile): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Adicionar Nova Skill</h5>
                        <form method="POST" action="../modules/users/add_skill.php">
                            <div class="row">
                                <div class="col-md-6">
                                    <select class="form-select" name="skill_id" required>
                                        <option value="">Selecione uma skill</option>
                                        <?php foreach ($all_skills as $skill): ?>
                                            <?php $has_skill = array_filter($user_skills, fn($s) => $s['idSkill'] == $skill['idSkill']); ?>
                                            <option value="<?= $skill['idSkill'] ?>" <?= $has_skill ? 'disabled' : '' ?>>
                                                <?= htmlspecialchars($skill['nome']) ?>
                                                <?= $has_skill ? '(já adicionada)' : '' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" name="nivel" required>
                                        <option value="">Nível</option>
                                        <option value="iniciante">Iniciante</option>
                                        <option value="intermedio">Intermediário</option>
                                        <option value="avancado">Avançado</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (empty($user_skills)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-star display-1 text-muted"></i>
                    <h4 class="mt-3">Nenhuma skill adicionada</h4>
                    <p class="text-muted"><?= $is_own_profile ? 'Adicione suas habilidades e competências!' : 'Este usuário ainda não adicionou skills.' ?></p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($user_skills as $skill): ?>
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0"><?= htmlspecialchars($skill['nome']) ?></h6>
                                        <?php if ($is_own_profile): ?>
                                            <form method="POST" action="../modules/users/remove_skill.php" class="d-inline">
                                                <input type="hidden" name="skill_id" value="<?= $skill['idSkill'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Remover esta skill?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                    <span class="badge bg-<?= $skill['nivel'] == 'avancado' ? 'success' : ($skill['nivel'] == 'intermedio' ? 'warning' : 'info') ?>">
                                        <?= ucfirst($skill['nivel']) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal de Edição de Perfil -->
<?php if ($is_own_profile): ?>
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Editar Perfil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="update_profile" value="1">
                    
                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome Completo</label>
                        <input type="text" class="form-control" id="nome" name="nome" 
                               value="<?= htmlspecialchars($profile_user['nome']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="curso" class="form-label">Curso</label>
                        <select class="form-select" id="curso" name="curso">
                            <option value="">Selecione seu curso</option>
                            <option value="Engenharia de Software" <?= $profile_user['curso'] == 'Engenharia de Software' ? 'selected' : '' ?>>Engenharia de Software</option>
                            <option value="Ciência da Computação" <?= $profile_user['curso'] == 'Ciência da Computação' ? 'selected' : '' ?>>Ciência da Computação</option>
                            <option value="Engenharia Elétrica" <?= $profile_user['curso'] == 'Engenharia Elétrica' ? 'selected' : '' ?>>Engenharia Elétrica</option>
                            <option value="Engenharia Mecânica" <?= $profile_user['curso'] == 'Engenharia Mecânica' ? 'selected' : '' ?>>Engenharia Mecânica</option>
                            <option value="Administração" <?= $profile_user['curso'] == 'Administração' ? 'selected' : '' ?>>Administração</option>
                            <option value="Medicina" <?= $profile_user['curso'] == 'Medicina' ? 'selected' : '' ?>>Medicina</option>
                            <option value="Direito" <?= $profile_user['curso'] == 'Direito' ? 'selected' : '' ?>>Direito</option>
                            <option value="Psicologia" <?= $profile_user['curso'] == 'Psicologia' ? 'selected' : '' ?>>Psicologia</option>
                            <option value="Outro" <?= $profile_user['curso'] == 'Outro' ? 'selected' : '' ?>>Outro</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="biografia" class="form-label">Biografia</label>
                        <textarea class="form-control" id="biografia" name="biografia" rows="4"><?= htmlspecialchars($profile_user['biografia'] ?? '') ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="foto_perfil" class="form-label">Foto de Perfil</label>
                        <input type="file" class="form-control" id="foto_perfil" name="foto_perfil" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/../shared/footer.php'; ?>
