<?php
/**
 * Página de Registro - NeuroCampus
 */

require_once __DIR__ . '/../shared/functions.php';

// Se já estiver logado, redirecionar para o feed
if (isLoggedIn()) {
    redirect('index.php');
}

// Processar formulário de registro
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../modules/auth/auth_functions.php';
    
    $auth = new Auth();
    $nome = sanitizeInput($_POST['nome'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $curso = sanitizeInput($_POST['curso'] ?? '');
    
    // Validar senhas
    if ($password !== $confirm_password) {
        $error = 'As senhas não coincidem';
    } else {
        $result = $auth->register($nome, $email, $password, $curso);
        
        if ($result['success']) {
            $_SESSION['flash_message'] = $result['message'];
            $_SESSION['flash_type'] = 'success';
            redirect('login.php');
        } else {
            $error = $result['message'];
        }
    }
}

$page_title = 'Cadastro';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - NeuroCampus</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- CSS Custom -->
    <link href="../assets/css/auth.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container-fluid vh-100 d-flex align-items-center justify-content-center">
        <div class="row w-100">
            <!-- Lado Esquerdo - Logo e Info -->
            <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-center align-items-center bg-primary text-white p-5">
                <div class="text-center">
                    <i class="bi bi-mortarboard-fill display-1 mb-4"></i>
                    <h1 class="display-4 fw-bold mb-3">NeuroCampus</h1>
                    <p class="lead mb-4">
                        Junte-se à comunidade acadêmica mais<br>
                        colaborativa e inovadora do campus.
                    </p>
                    <div class="text-start mt-5">
                        <h5 class="mb-3">Por que se cadastrar?</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Conecte-se com estudantes e professores
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Compartilhe conhecimento e experiências
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Participe de projetos colaborativos
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Construa sua reputação acadêmica
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Acesse oportunidades exclusivas
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Lado Direito - Formulário de Registro -->
            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                <div class="w-100" style="max-width: 450px;">
                    <!-- Logo Mobile -->
                    <div class="text-center d-lg-none mb-4">
                        <i class="bi bi-mortarboard-fill display-4 text-primary"></i>
                        <h2 class="fw-bold text-primary">NeuroCampus</h2>
                    </div>
                    
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h3 class="text-center mb-4">Criar Conta</h3>
                            <p class="text-muted text-center mb-4">
                                Preencha os dados abaixo para começar
                            </p>
                            
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?= $error ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
                                <!-- Nome Completo -->
                                <div class="mb-3">
                                    <label for="nome" class="form-label">Nome Completo</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-person"></i>
                                        </span>
                                        <input type="text" class="form-control" id="nome" name="nome" 
                                               placeholder="Seu nome completo" required value="<?= $_POST['nome'] ?? '' ?>">
                                    </div>
                                </div>
                                
                                <!-- Email -->
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-envelope"></i>
                                        </span>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               placeholder="seu@email.com" required value="<?= $_POST['email'] ?? '' ?>">
                                    </div>
                                </div>
                                
                                <!-- Curso -->
                                <div class="mb-3">
                                    <label for="curso" class="form-label">Curso</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-book"></i>
                                        </span>
                                        <select class="form-select" id="curso" name="curso" required>
                                            <option value="">Selecione seu curso</option>
                                            <option value="Engenharia de Software" <?= ($_POST['curso'] ?? '') == 'Engenharia de Software' ? 'selected' : '' ?>>Engenharia de Software</option>
                                            <option value="Ciência da Computação" <?= ($_POST['curso'] ?? '') == 'Ciência da Computação' ? 'selected' : '' ?>>Ciência da Computação</option>
                                            <option value="Engenharia Elétrica" <?= ($_POST['curso'] ?? '') == 'Engenharia Elétrica' ? 'selected' : '' ?>>Engenharia Elétrica</option>
                                            <option value="Engenharia Mecânica" <?= ($_POST['curso'] ?? '') == 'Engenharia Mecânica' ? 'selected' : '' ?>>Engenharia Mecânica</option>
                                            <option value="Administração" <?= ($_POST['curso'] ?? '') == 'Administração' ? 'selected' : '' ?>>Administração</option>
                                            <option value="Medicina" <?= ($_POST['curso'] ?? '') == 'Medicina' ? 'selected' : '' ?>>Medicina</option>
                                            <option value="Direito" <?= ($_POST['curso'] ?? '') == 'Direito' ? 'selected' : '' ?>>Direito</option>
                                            <option value="Psicologia" <?= ($_POST['curso'] ?? '') == 'Psicologia' ? 'selected' : '' ?>>Psicologia</option>
                                            <option value="Outro" <?= ($_POST['curso'] ?? '') == 'Outro' ? 'selected' : '' ?>>Outro</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <!-- Senha -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Senha</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password" class="form-control" id="password" name="password" 
                                               placeholder="Mínimo 6 caracteres" required minlength="6">
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="bi bi-eye" id="eyeIcon"></i>
                                        </button>
                                    </div>
                                    <div class="form-text">A senha deve ter pelo menos 6 caracteres</div>
                                </div>
                                
                                <!-- Confirmar Senha -->
                                <div class="mb-3">
                                    <label for="confirm_password" class="form-label">Confirmar Senha</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-lock-fill"></i>
                                        </span>
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                                               placeholder="Digite a senha novamente" required minlength="6">
                                    </div>
                                </div>
                                
                                <!-- Termos e Condições -->
                                <div class="mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                        <label class="form-check-label" for="terms">
                                            Li e aceito os <a href="terms.php" target="_blank">Termos de Uso</a> 
                                            e a <a href="privacy.php" target="_blank">Política de Privacidade</a>
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Botão de Registro -->
                                <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                                    <i class="bi bi-person-plus me-2"></i>
                                    Criar Conta
                                </button>
                            </form>
                            
                            <!-- Divisor -->
                            <div class="text-center mb-3">
                                <span class="text-muted">ou</span>
                            </div>
                            
                            <!-- Registro Social -->
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary" type="button">
                                    <i class="bi bi-google me-2"></i>
                                    Cadastrar com Google
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Link para Login -->
                    <div class="text-center mt-4">
                        <p class="text-muted">
                            Já tem uma conta? 
                            <a href="login.php" class="text-decoration-none fw-bold">
                                Faça login aqui
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('bi-eye');
                eyeIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');
            }
        });
        
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            
            // You can add visual feedback here if needed
        });
        
        // Auto-focus on name field
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('nome').focus();
        });
    </script>
</body>
</html>
