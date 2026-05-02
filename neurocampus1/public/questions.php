<?php
/**
 * Página de Perguntas - NeuroCampus
 */

require_once __DIR__ . '/../shared/functions.php';
requireAuth(); // Proteger página

$page_title = 'Perguntas';

// Processar criação de pergunta
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_question'])) {
    require_once __DIR__ . '/../modules/questions/question_functions.php';
    
    $question = new Question();
    $titulo = sanitizeInput($_POST['titulo'] ?? '');
    $conteudo = sanitizeInput($_POST['conteudo'] ?? '');
    
    $result = $question->createQuestion(getCurrentUserId(), $titulo, $conteudo);
    
    $_SESSION['flash_message'] = $result['message'];
    $_SESSION['flash_type'] = $result['success'] ? 'success' : 'error';
    
    if ($result['success']) {
        redirect('questions.php');
    }
}

// Obter lista de perguntas
require_once __DIR__ . '/../modules/questions/question_functions.php';
$question_obj = new Question();
$questions = $question_obj->getQuestions(20);

// Processar busca
$search_query = $_GET['search'] ?? '';
if ($search_query) {
    $questions = $question_obj->searchQuestions($search_query);
}
?>

<?php include __DIR__ . '/../shared/header.php'; ?>

<div class="py-4">
    <!-- Título da Página -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="bi bi-question-circle me-2"></i>
            Fórum de Perguntas
        </h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createQuestionModal">
            <i class="bi bi-plus-circle me-2"></i>
            Fazer Pergunta
        </button>
    </div>
    
    <!-- Barra de Busca -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="">
                <div class="input-group">
                    <input type="text" class="form-control" name="search" 
                           placeholder="Buscar perguntas..." value="<?= htmlspecialchars($search_query) ?>">
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Lista de Perguntas -->
    <div class="row">
        <div class="col-lg-8">
            <?php if (empty($questions)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-question-circle display-1 text-muted"></i>
                    <h4 class="mt-3">
                        <?= $search_query ? 'Nenhuma pergunta encontrada' : 'Nenhuma pergunta ainda' ?>
                    </h4>
                    <p class="text-muted">
                        <?= $search_query ? 'Tente outros termos de busca.' : 'Seja o primeiro a fazer uma pergunta!' ?>
                    </p>
                </div>
            <?php else: ?>
                <?php foreach ($questions as $question): ?>
                    <div class="card shadow-sm mb-3">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto text-center">
                                    <div class="bg-light rounded p-2">
                                        <div class="fw-bold text-primary"><?= $question['num_respostas'] ?></div>
                                        <small class="text-muted">respostas</small>
                                    </div>
                                </div>
                                
                                <div class="col">
                                    <h6 class="mb-2">
                                        <a href="question_view.php?id=<?= $question['idPergunta'] ?>" class="text-decoration-none">
                                            <?= htmlspecialchars($question['titulo']) ?>
                                        </a>
                                    </h6>
                                    <p class="mb-2 text-muted small">
                                        <?= limitText(strip_tags($question['conteudo']), 200) ?>
                                    </p>
                                    <div class="d-flex align-items-center text-muted small">
                                        <img src="../assets/images/default-avatar.png" alt="Perfil" 
                                             class="rounded-circle me-2" width="24" height="24">
                                        <span><?= htmlspecialchars($question['nome']) ?></span>
                                        <span class="mx-2">•</span>
                                        <span><?= formatDate($question['data_criacao']) ?></span>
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
                    <h6 class="card-title mb-3">Estatísticas do Fórum</h6>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total de Perguntas</span>
                        <span class="badge bg-primary"><?= count($questions) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Respondidas Hoje</span>
                        <span class="badge bg-success">0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Usuários Ativos</span>
                        <span class="badge bg-info">0</span>
                    </div>
                </div>
            </div>
            
            <!-- Tags Populares -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title mb-3">Tags Populares</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-secondary">php</span>
                        <span class="badge bg-secondary">javascript</span>
                        <span class="badge bg-secondary">html</span>
                        <span class="badge bg-secondary">css</span>
                        <span class="badge bg-secondary">mysql</span>
                        <span class="badge bg-secondary">bootstrap</span>
                        <span class="badge bg-secondary">algoritmos</span>
                        <span class="badge bg-secondary">estrutura-de-dados</span>
                    </div>
                </div>
            </div>
            
            <!-- Perguntas Recentes -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="card-title mb-3">Perguntas Recentes</h6>
                    <?php $recent_questions = array_slice($questions, 0, 5); ?>
                    <?php if (empty($recent_questions)): ?>
                        <p class="text-muted small">Nenhuma pergunta recente.</p>
                    <?php else: ?>
                        <?php foreach ($recent_questions as $recent): ?>
                            <div class="mb-2">
                                <a href="question_view.php?id=<?= $recent['idPergunta'] ?>" class="text-decoration-none small">
                                    <?= limitText($recent['titulo'], 50) ?>
                                </a>
                                <div class="text-muted small">
                                    <?= $recent['num_respostas'] ?> respostas
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Nova Pergunta -->
<div class="modal fade" id="createQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Fazer Nova Pergunta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="create_question" value="1">
                    
                    <div class="mb-3">
                        <label for="titulo" class="form-label">Título da Pergunta</label>
                        <input type="text" class="form-control" id="titulo" name="titulo" 
                               placeholder="Seja específico e claro..." required>
                        <div class="form-text">Um bom título ajuda a obter melhores respostas.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="conteudo" class="form-label">Descrição Detalhada</label>
                        <textarea class="form-control" id="conteudo" name="conteudo" rows="8" 
                                  placeholder="Forneça todos os detalhes necessários..." required></textarea>
                        <div class="form-text">
                            Inclua exemplos, código ou qualquer informação relevante.
                        </div>
                    </div>
                    
                    <!-- Dicas -->
                    <div class="alert alert-info">
                        <h6><i class="bi bi-lightbulb me-2"></i>Dicas para uma boa pergunta:</h6>
                        <ul class="mb-0 small">
                            <li>Seja claro e específico</li>
                            <li>Forneça contexto suficiente</li>
                            <li>Inclua exemplos ou código quando aplicável</li>
                            <li>Verifique se a pergunta já foi feita antes</li>
                        </ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send me-2"></i>Publicar Pergunta
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>

<script>
// Auto-resize textarea
document.getElementById('conteudo').addEventListener('input', function() {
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
