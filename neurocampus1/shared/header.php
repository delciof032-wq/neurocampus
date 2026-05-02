<?php
/**
 * Header Compartilhado - NeuroCampus
 * Componente de cabeçalho para todas as páginas
 */

require_once __DIR__ . '/functions.php';

// Iniciar sessão se não estiver ativa
secureSessionStart();

// Obter notificações não lidas
$unread_count = 0;
if (isLoggedIn()) {
    require_once __DIR__ . '/../modules/notifications/notification_functions.php';
    $notification = new Notification();
    $unread_count = $notification->getUnreadCount(getCurrentUserId());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title . ' - ' : '' ?>NeuroCampus</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- CSS Custom -->
    <link href="../assets/css/style.css" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/images/favicon.ico">
</head>
<body>
    <!-- Header Principal -->
    <header class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container-fluid">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center" href="../public/index.php">
                <i class="bi bi-mortarboard-fill me-2"></i>
                <strong>NeuroCampus</strong>
            </a>
            
            <!-- Botão Mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Conteúdo do Navbar -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <?php if (isLoggedIn()): ?>
                    <!-- Barra de Pesquisa -->
                    <form class="d-flex mx-auto my-2 my-lg-0" style="max-width: 400px;">
                        <input class="form-control me-2" type="search" placeholder="Pesquisar..." aria-label="Pesquisar">
                        <button class="btn btn-outline-light" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                    
                    <!-- Menu do Usuário -->
                    <ul class="navbar-nav ms-auto">
                        <!-- Notificações -->
                        <li class="nav-item dropdown">
                            <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-bell-fill"></i>
                                <?php if ($unread_count > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        <?= $unread_count > 99 ? '99+' : $unread_count ?>
                                    </span>
                                <?php endif; ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" style="min-width: 300px;">
                                <li><h6 class="dropdown-header">Notificações</h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <?php
                                $recent_notifications = $notification->getRecentNotifications(getCurrentUserId());
                                if (empty($recent_notifications)):
                                ?>
                                    <li><span class="dropdown-item text-muted">Nenhuma notificação</span></li>
                                <?php else: ?>
                                    <?php foreach ($recent_notifications as $notif): ?>
                                        <li>
                                            <a class="dropdown-item <?= !$notif['lida'] ? 'fw-bold' : '' ?>" 
                                               href="<?= $notif['link'] ?: '#' ?>">
                                                <small class="text-muted"><?= formatDate($notif['data_criacao']) ?></small><br>
                                                <?= limitText($notif['mensagem'], 80) ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-center" href="../public/notifications.php">
                                        Ver todas as notificações
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                        <!-- Perfil do Usuário -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <img src="../assets/images/default-avatar.png" alt="Perfil" class="rounded-circle me-2" width="30" height="30" 
                                     onerror="this.src='../assets/images/default-avatar.png'">
                                <span class="d-none d-lg-inline"><?= getCurrentUserName() ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="../public/profile.php">
                                        <i class="bi bi-person me-2"></i> Meu Perfil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="../public/settings.php">
                                        <i class="bi bi-gear me-2"></i> Configurações
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="../modules/auth/logout.php">
                                        <i class="bi bi-box-arrow-right me-2"></i> Sair
                                    </a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                <?php else: ?>
                    <!-- Menu para não logados -->
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="../public/login.php">Entrar</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-outline-light ms-2 px-3" href="../public/register.php">Cadastrar</a>
                        </li>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </header>
    
    <!-- Container Principal -->
    <?php if (isLoggedIn()): ?>
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                    <?php include __DIR__ . '/sidebar.php'; ?>
                </nav>
                
                <!-- Conteúdo Principal -->
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <?php else: ?>
        <div class="container">
            <main>
    <?php endif; ?>
        
        <!-- Mensagens Flash -->
        <?php if (isset($_SESSION['flash_message'])): ?>
            <div class="mt-3">
                <?= showAlert($_SESSION['flash_message'], $_SESSION['flash_type'] ?? 'info') ?>
            </div>
            <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
        <?php endif; ?>
