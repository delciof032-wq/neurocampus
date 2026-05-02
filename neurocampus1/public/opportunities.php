<?php
/**
 * Página de Publicar Oportunidades - NeuroCampus
 */

require_once __DIR__ . '/../shared/functions.php';
requireAuth(); // Proteger página

$page_title = 'Publicar Oportunidade';

// Processar criação de oportunidade
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_opportunity'])) {
    $titulo = sanitizeInput($_POST['titulo'] ?? '');
    $categoria = sanitizeInput($_POST['categoria'] ?? '');
    $empresa = sanitizeInput($_POST['empresa'] ?? '');
    $localizacao = sanitizeInput($_POST['localizacao'] ?? '');
    $remuneracao = sanitizeInput($_POST['remuneracao'] ?? '');
    $descricao = sanitizeInput($_POST['descricao'] ?? '');
    $requisitos = sanitizeInput($_POST['requisitos'] ?? '');
    $link = sanitizeInput($_POST['link'] ?? '');
    $data_expiracao = $_POST['data_expiracao'] ?? '';
    
    // Validação básica
    if (empty($titulo) || empty($categoria) || empty($empresa) || empty($descricao)) {
        $_SESSION['flash_message'] = 'Título, categoria, empresa e descrição são obrigatórios!';
        $_SESSION['flash_type'] = 'error';
    } else {
        // Simulação de salvamento (futuramente implementar com banco)
        $_SESSION['flash_message'] = 'Oportunidade publicada com sucesso! Após implementação do banco, estará disponível para outros usuários.';
        $_SESSION['flash_type'] = 'success';
        
        // Redirecionar para limpar formulário
        redirect('opportunities.php');
    }
}
?>

<?php include __DIR__ . '/../shared/header.php'; ?>

<div class="py-4">
    <!-- Título da Página -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center mb-5">
                <h1 class="h3 mb-3">
                    <i class="bi bi-briefcase me-2"></i>
                    Publicar Oportunidade Acadêmica
                </h1>
                <p class="text-muted lead">
                    Compartilhe vagas de estágio, emprego, projetos de pesquisa ou outras oportunidades 
                    com a comunidade acadêmica do NeuroCampus.
                </p>
            </div>
            
            <!-- Formulário Principal -->
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="">
                        <input type="hidden" name="create_opportunity" value="1">
                        
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label for="titulo" class="form-label fw-bold">
                                        <i class="bi bi-type me-2"></i>Título da Oportunidade
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="titulo" name="titulo" 
                                           placeholder="Ex: Estágio em Desenvolvimento Web" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="categoria" class="form-label fw-bold">
                                        <i class="bi bi-tag me-2"></i>Categoria
                                    </label>
                                    <select class="form-select form-select-lg" id="categoria" name="categoria" required>
                                        <option value="">Selecione</option>
                                        <option value="estagio">Estágio</option>
                                        <option value="emprego">Emprego</option>
                                        <option value="voluntario">Voluntário</option>
                                        <option value="pesquisa">Pesquisa</option>
                                        <option value="outro">Outro</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="empresa" class="form-label fw-bold">
                                        <i class="bi bi-building me-2"></i>Empresa/Instituição
                                    </label>
                                    <input type="text" class="form-control" id="empresa" name="empresa" 
                                           placeholder="Nome da empresa ou instituição" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="localizacao" class="form-label fw-bold">
                                        <i class="bi bi-geo-alt me-2"></i>Localização
                                    </label>
                                    <input type="text" class="form-control" id="localizacao" name="localizacao" 
                                           placeholder="Cidade/Estado ou 'Remoto'">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="remuneracao" class="form-label fw-bold">
                                        <i class="bi bi-currency-exchange me-2"></i>Remuneração
                                    </label>
                                    <input type="text" class="form-control" id="remuneracao" name="remuneracao" 
                                           placeholder="Ex: R$ 1.500,00 ou 'Bolsa' ou 'Não remunerado'">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="link" class="form-label fw-bold">
                                        <i class="bi bi-link-45deg me-2"></i>Link para Candidatura
                                    </label>
                                    <input type="url" class="form-control" id="link" name="link" 
                                           placeholder="https://exemplo.com/inscricao">
                                    <div class="form-text">Onde os interessados podem se candidatar</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="descricao" class="form-label fw-bold">
                                <i class="bi bi-text-paragraph me-2"></i>Descrição Detalhada
                            </label>
                            <textarea class="form-control" id="descricao" name="descricao" rows="5" 
                                      placeholder="Descreva a oportunidade, atividades, benefícios, perfil do candidato..." required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="requisitos" class="form-label fw-bold">
                                <i class="bi bi-person-check me-2"></i>Requisitos e Qualificações
                            </label>
                            <textarea class="form-control" id="requisitos" name="requisitos" rows="4" 
                                      placeholder="Formação acadêmica, conhecimentos técnicos, idiomas, experiências..." required></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="data_expiracao" class="form-label fw-bold">
                                        <i class="bi bi-calendar-event me-2"></i>Data de Expiração
                                    </label>
                                    <input type="date" class="form-control" id="data_expiracao" name="data_expiracao">
                                    <div class="form-text">Deixe em branco se não houver data limite</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="contato" class="form-label fw-bold">
                                        <i class="bi bi-envelope me-2"></i>Email/Contato
                                    </label>
                                    <input type="email" class="form-control" id="contato" name="contato" 
                                           placeholder="Email para contato ou informações">
                                    <div class="form-text">Opcional: para dúvidas sobre a vaga</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="bi bi-send me-2"></i>
                                Publicar Oportunidade
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Informações Adicionais -->
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-info-circle me-2"></i>
                        Informações Importantes
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary mb-2">
                                <i class="bi bi-check-circle me-2"></i>
                                O que publicar?
                            </h6>
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-briefcase text-primary me-2"></i>
                                    <strong>Estágios:</strong> Oportunidades para estudantes
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-briefcase text-success me-2"></i>
                                    <strong>Empregos:</strong> Vagas para profissionais
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-heart text-info me-2"></i>
                                    <strong>Voluntariado:</strong> Trabalho sem remuneração
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-search text-warning me-2"></i>
                                    <strong>Pesquisa:</strong> Projetos acadêmicos
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="fw-bold text-primary mb-2">
                                <i class="bi bi-shield-check me-2"></i>
                                Diretrizes da Comunidade
                            </h6>
                            <ul class="list-unstyled small">
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Seja claro e específico na descrição
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Informe requisitos realistas
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Mantenha as informações atualizadas
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-check-circle text-success me-2"></i>
                                    Responda aos candidatos prontamente
                                </li>
                            </ul>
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
 * Funções auxiliares para oportunidades
 */
function getOpportunityCategoryName($category) {
    $categories = [
        'estagio' => 'Estágio',
        'emprego' => 'Emprego',
        'voluntario' => 'Voluntário',
        'pesquisa' => 'Pesquisa',
        'outro' => 'Outro'
    ];
    
    return $categories[$category] ?? 'Outro';
}

function getOpportunityBadgeColor($category) {
    $colors = [
        'estagio' => 'primary',
        'emprego' => 'success',
        'voluntario' => 'info',
        'pesquisa' => 'warning',
        'outro' => 'secondary'
    ];
    
    return $colors[$category] ?? 'secondary';
}
?>

<script>
// Compartilhar oportunidade
function shareOpportunity(id) {
    if (navigator.share) {
        navigator.share({
            title: 'Oportunidade Acadêmica',
            text: 'Confira esta oportunidade no NeuroCampus',
            url: window.location.href
        });
    } else {
        // Copiar link para área de transferência
        navigator.clipboard.writeText(window.location.href);
        showAlert('Link copiado para a área de transferência!', 'success');
    }
}

// Auto-resize textareas
document.querySelectorAll('textarea').forEach(textarea => {
    textarea.addEventListener('input', function() {
        this.style.height = 'auto';
        this.style.height = this.scrollHeight + 'px';
    });
});
</script>
