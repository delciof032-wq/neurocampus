<?php
/**
 * Página de Ranking - NeuroCampus
 */

require_once __DIR__ . '/../shared/functions.php';
requireAuth(); // Proteger página

$page_title = 'Ranking';

// Obter usuários com maior reputação
require_once __DIR__ . '/../modules/users/user_functions.php';
$user = new User();
$top_users = $user->getTopUsers(50);

// Obter posição do usuário atual se estiver logado
$current_user_rank = null;
if (isLoggedIn()) {
    $current_user = $user->getReputation(getCurrentUserId());
    // Simulação - na implementação real, buscaria a posição no ranking
    $current_user_rank = rand(1, 100); // Temporário
}
?>

<?php include __DIR__ . '/../shared/header.php'; ?>

<div class="py-4">
    <!-- Título da Página -->
    <div class="text-center mb-5">
        <h1 class="h3 mb-3">
            <i class="bi bi-trophy me-2 text-warning"></i>
            Ranking de Usuários
        </h1>
        <p class="text-muted lead">
            Os membros mais influentes e ativos da comunidade NeuroCampus
        </p>
    </div>
    
    <!-- Card do Usuário Atual -->
    <?php if ($current_user_rank): ?>
        <div class="card shadow-sm mb-4 border-warning">
            <div class="card-body bg-light">
                <div class="text-center">
                    <h5 class="card-title mb-2">
                        <i class="bi bi-person-badge me-2"></i>
                        Sua Posição
                    </h5>
                    <div class="display-4 fw-bold text-warning mb-2">
                        #<?= $current_user_rank ?>
                    </div>
                    <p class="text-muted mb-0">
                        Continue participando para subir no ranking!
                    </p>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Filtros de Ranking -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <label for="period" class="form-label">Período</label>
                    <select class="form-select" id="period">
                        <option value="all">Todo o tempo</option>
                        <option value="month">Este mês</option>
                        <option value="week">Esta semana</option>
                        <option value="today">Hoje</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="category" class="form-label">Categoria</label>
                    <select class="form-select" id="category">
                        <option value="all">Geral</option>
                        <option value="posts">Posts</option>
                        <option value="questions">Perguntas</option>
                        <option value="answers">Respostas</option>
                        <option value="projects">Projetos</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabela de Ranking -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="text-center" style="width: 80px;">Posição</th>
                            <th scope="col">Usuário</th>
                            <th scope="col" class="text-center">Nível</th>
                            <th scope="col" class="text-center">Pontos</th>
                            <th scope="col" class="text-center">Posts</th>
                            <th scope="col" class="text-center">Perguntas</th>
                            <th scope="col" class="text-center">Respostas</th>
                            <th scope="col" class="text-center">Seguidores</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($top_users)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-trophy display-4 mb-3"></i>
                                        <h5>Nenhum usuário no ranking ainda</h5>
                                        <p>Seja o primeiro a participar!</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($top_users as $index => $rank_user): ?>
                                <tr class="<?= $current_user_rank == ($index + 1) ? 'table-warning' : '' ?>">
                                    <td class="text-center">
                                        <?php if ($index < 3): ?>
                                            <span class="badge bg-warning text-dark fs-6">
                                                <i class="bi bi-trophy-fill me-1"></i>
                                                <?= $index + 1 ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary fs-6">
                                                <?= $index + 1 ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?= $rank_user['foto_perfil'] ? '../assets/images/profiles/' . $rank_user['foto_perfil'] : '../assets/images/default-avatar.png' ?>" 
                                                 alt="Avatar" class="rounded-circle me-3" width="40" height="40">
                                            <div>
                                                <div class="fw-bold"><?= htmlspecialchars($rank_user['nome']) ?></div>
                                                <small class="text-muted"><?= htmlspecialchars($rank_user['curso'] ?? 'Curso não informado') ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= getLevelBadgeColor($rank_user['nivel']) ?>">
                                            <?= htmlspecialchars($rank_user['nivel']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <strong class="text-primary"><?= number_format($rank_user['pontos'] ?? 0) ?></strong>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-info"><?= $rank_user['total_posts'] ?? 0 ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success"><?= $rank_user['total_questions'] ?? 0 ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning"><?= $rank_user['total_answers'] ?? 0 ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-primary"><?= $rank_user['total_seguidores'] ?? 0 ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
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
</div>

<!-- Seção de Estatísticas -->
<div class="row mt-5">
    <div class="col-md-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <i class="bi bi-people display-4 text-primary mb-3"></i>
                <h5 class="card-title">Total de Usuários</h5>
                <p class="display-6 fw-bold text-primary">1,234</p>
                <small class="text-muted">Cadastrados na plataforma</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <i class="bi bi-chat-square-text display-4 text-success mb-3"></i>
                <h5 class="card-title">Posts esta Semana</h5>
                <p class="display-6 fw-bold text-success">456</p>
                <small class="text-muted">Publicações compartilhadas</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <i class="bi bi-question-circle display-4 text-warning mb-3"></i>
                <h5 class="card-title">Perguntas Respondidas</h5>
                <p class="display-6 fw-bold text-warning">89</p>
                <small class="text-muted">Taxa de resposta: 78%</small>
            </div>
        </div>
    </div>
</div>

<!-- Seção de Conquistas -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-award me-2"></i>
                    Conquistas e Badges
                </h5>
                <div class="row">
                    <div class="col-md-3 text-center mb-3">
                        <div class="p-3">
                            <i class="bi bi-star-fill display-1 text-warning mb-2"></i>
                            <h6>Primeiro Post</h6>
                            <small class="text-muted">Publicou seu primeiro post</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <div class="p-3">
                            <i class="bi bi-lightbulb-fill display-1 text-info mb-2"></i>
                            <h6>Resposta Útil</h6>
                            <small class="text-muted">10 respostas úteis</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <div class="p-3">
                            <i class="bi bi-people-fill display-1 text-success mb-2"></i>
                            <h6>Colaborador</h6>
                            <small class="text-muted">Participou de 5 projetos</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center mb-3">
                        <div class="p-3">
                            <i class="bi bi-trophy-fill display-1 text-danger mb-2"></i>
                            <h6>Top 10</h6>
                            <small class="text-muted">Esteve no ranking</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>

<?php
/**
 * Funções auxiliares para o ranking
 */
function getLevelBadgeColor($level) {
    $colors = [
        'Iniciante' => 'secondary',
        'Júnior' => 'info',
        'Intermediário' => 'primary',
        'Avançado' => 'success',
        'Mestre' => 'danger'
    ];
    
    return $colors[$level] ?? 'secondary';
}
?>

<script>
// Filtros de ranking
document.getElementById('period').addEventListener('change', function() {
    // Implementar filtro por período
    console.log('Período alterado:', this.value);
});

document.getElementById('category').addEventListener('change', function() {
    // Implementar filtro por categoria
    console.log('Categoria alterada:', this.value);
});

// Animação dos números
document.addEventListener('DOMContentLoaded', function() {
    const numbers = document.querySelectorAll('.display-4, .display-6');
    numbers.forEach(number => {
        const finalValue = parseInt(number.textContent);
        let currentValue = 0;
        const increment = Math.ceil(finalValue / 50);
        
        const counter = setInterval(() => {
            currentValue += increment;
            if (currentValue >= finalValue) {
                currentValue = finalValue;
                clearInterval(counter);
            }
            number.textContent = Math.floor(currentValue);
        }, 20);
    });
});

// Destacar usuário atual
document.addEventListener('DOMContentLoaded', function() {
    const currentRow = document.querySelector('.table-warning');
    if (currentRow) {
        currentRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        // Adicionar efeito de brilho
        currentRow.style.transition = 'background-color 0.5s';
        setTimeout(() => {
            currentRow.style.backgroundColor = '#fff3cd';
        }, 100);
        setTimeout(() => {
            currentRow.style.backgroundColor = '';
        }, 2000);
    }
});
</script>
