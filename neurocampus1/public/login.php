<?php
/**
 * Página de Login - NeuroCampus
 */

require_once __DIR__ . '/../shared/functions.php';

// Se já estiver logado, redirecionar para o feed
if (isLoggedIn()) {
    redirect('index.php');
}

// Processar formulário de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../modules/auth/auth_functions.php';
    
    $auth = new Auth();
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    $result = $auth->login($email, $password);
    
    if ($result['success']) {
        $_SESSION['flash_message'] = $result['message'];
        $_SESSION['flash_type'] = 'success';
        redirect('index.php');
    } else {
        $error = $result['message'];
    }
}

$page_title = 'Login';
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
                        Rede social acadêmica para compartilhar conhecimento,<br>
                        colaborar em projetos e construir o futuro juntos.
                    </p>
                    <div class="row text-start mt-5">
                        <div class="col-6 mb-3">
                            <i class="bi bi-people-fill fs-3"></i>
                            <h6>Comunidade Ativa</h6>
                            <small>Conecte-se com estudantes e professores</small>
                        </div>
                        <div class="col-6 mb-3">
                            <i class="bi bi-lightbulb-fill fs-3"></i>
                            <h6>Compartilhe Ideias</h6>
                            <small>Publique e discuta conhecimento</small>
                        </div>
                        <div class="col-6 mb-3">
                            <i class="bi bi-rocket-takeoff-fill fs-3"></i>
                            <h6>Projetos Colaborativos</h6>
                            <small>Trabalhe em equipe em projetos inovadores</small>
                        </div>
                        <div class="col-6 mb-3">
                            <i class="bi bi-trophy-fill fs-3"></i>
                            <h6>Reconhecimento</h6>
                            <small>Ganhe reputação e destaque na comunidade</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Lado Direito - Formulário de Login -->
            <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
                <div class="w-100" style="max-width: 400px;">
                    <!-- Logo Mobile -->
                    <div class="text-center d-lg-none mb-4">
                        <i class="bi bi-mortarboard-fill display-4 text-primary"></i>
                        <h2 class="fw-bold text-primary">NeuroCampus</h2>
                    </div>
                    
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h3 class="text-center mb-4">Bem-vindo de volta!</h3>
                            <p class="text-muted text-center mb-4">
                                Entre na sua conta para continuar
                            </p>
                            
                            <?php if (isset($error)): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?= $error ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="">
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
                                
                                <!-- Senha -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">Senha</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="bi bi-lock"></i>
                                        </span>
                                        <input type="password" class="form-control" id="password" name="password" 
                                               placeholder="••••••••" required>
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="bi bi-eye" id="eyeIcon"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Lembrar-me e Esqueci senha -->
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                        <label class="form-check-label" for="remember">
                                            Lembrar-me
                                        </label>
                                    </div>
                                    <a href="forgot_password.php" class="text-decoration-none small">
                                        Esqueceu a senha?
                                    </a>
                                </div>
                                
                                <!-- Botão de Login -->
                                <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>
                                    Entrar
                                </button>
                            </form>
                            
                            <!-- Divisor -->
                            <div class="text-center mb-3">
                                <span class="text-muted">ou</span>
                            </div>
                            
                            <!-- Login Social -->
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary" type="button">
                                    <i class="bi bi-google me-2"></i>
                                    Entrar com Google
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Link para Registro -->
                    <div class="text-center mt-4">
                        <p class="text-muted">
                            Ainda não tem uma conta? 
                            <a href="register.php" class="text-decoration-none fw-bold">
                                Cadastre-se gratuitamente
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
        
        // Auto-focus on email field
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('email').focus();
        });
    </script>
</body>
</html>
