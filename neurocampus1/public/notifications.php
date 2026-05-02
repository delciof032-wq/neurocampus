<?php
/**
 * Página de Notificações - NeuroCampus
 */

require_once __DIR__ . '/../shared/functions.php';
requireAuth(); // Proteger página

$page_title = 'Notificações';

// Processar ações
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../modules/notifications/notification_functions.php';
    $notification = new Notification();
    
    if (isset($_POST['mark_read'])) {
        $notif_id = $_POST['notification_id'] ?? 0;
        $result = $notification->markAsRead($notif_id, getCurrentUserId());
    } elseif (isset($_POST['mark_all_read'])) {
        $result = $notification->markAllAsRead(getCurrentUserId());
    } elseif (isset($_POST['delete_notification'])) {
        $notif_id = $_POST['notification_id'] ?? 0;
        $result = $notification->deleteNotification($notif_id, getCurrentUserId());
    }
    
    if (isset($result)) {
        $_SESSION['flash_message'] = $result['message'];
        $_SESSION['flash_type'] = $result['success'] ? 'success' : 'error';
        redirect('notifications.php');
    }
}

// Obter notificações
require_once __DIR__ . '/../modules/notifications/notification_functions.php';
$notification_obj = new Notification();

$show_unread = $_GET['filter'] ?? 'all';
$notifications = $notification_obj->getUserNotifications(getCurrentUserId(), 50, $show_unread === 'unread');
$unread_count = $notification_obj->getUnreadCount(getCurrentUserId());
?>

<?php include __DIR__ . '/../shared/header.php'; ?>

<div class="py-4">
    <!-- Título da Página -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="bi bi-bell me-2"></i>
            Notificações
            <?php if ($unread_count > 0): ?>
                <span class="badge bg-danger ms-2"><?= $unread_count ?></span>
            <?php endif; ?>
        </h1>
        
        <div class="btn-group">
            <?php if ($unread_count > 0): ?>
                <form method="POST" action="" class="d-inline">
                    <input type="hidden" name="mark_all_read" value="1">
                    <button type="submit" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-check-all me-2"></i>Marcar todas como lidas
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="btn-group" role="group">
                <a href="notifications.php?filter=all" 
                   class="btn <?= $show_unread === 'all' ? 'btn-primary' : 'btn-outline-primary' ?>">
                    Todas
                </a>
                <a href="notifications.php?filter=unread" 
                   class="btn <?= $show_unread === 'unread' ? 'btn-primary' : 'btn-outline-primary' ?>">
                    Não lidas
                    <?php if ($unread_count > 0): ?>
                        <span class="badge bg-danger ms-1"><?= $unread_count ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Lista de Notificações -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <?php if (empty($notifications)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-bell display-1 text-muted"></i>
                    <h4 class="mt-3">
                        <?= $show_unread === 'unread' ? 'Nenhuma notificação não lida' : 'Nenhuma notificação' ?>
                    </h4>
                    <p class="text-muted">
                        <?= $show_unread === 'unread' 
                            ? 'Todas as suas notificações estão atualizadas!' 
                            : 'Você não tem notificações no momento.' 
                        ?>
                    </p>
                </div>
            <?php else: ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($notifications as $notif): ?>
                        <div class="list-group-item <?= !$notif['lida'] ? 'bg-light' : '' ?>">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <div class="bg-primary rounded-circle p-2 text-white">
                                        <i class="bi <?= getNotificationIcon($notif['mensagem']) ?>"></i>
                                    </div>
                                </div>
                                
                                <div class="col">
                                    <?php if ($notif['link']): ?>
                                        <a href="<?= $notif['link'] ?>" class="text-decoration-none">
                                            <div class="<?= !$notif['lida'] ? 'fw-bold' : '' ?>">
                                                <?= htmlspecialchars($notif['mensagem']) ?>
                                            </div>
                                        </a>
                                    <?php else: ?>
                                        <div class="<?= !$notif['lida'] ? 'fw-bold' : '' ?>">
                                            <?= htmlspecialchars($notif['mensagem']) ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <small class="text-muted">
                                        <?= formatDate($notif['data_criacao']) ?>
                                        <?php if (!$notif['lida']): ?>
                                            <span class="badge bg-primary ms-2">Nova</span>
                                        <?php endif; ?>
                                    </small>
                                </div>
                                
                                <div class="col-auto">
                                    <div class="dropdown">
                                        <button class="btn btn-sm" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <?php if (!$notif['lida']): ?>
                                                <li>
                                                    <form method="POST" action="" class="mb-0">
                                                        <input type="hidden" name="mark_read" value="1">
                                                        <input type="hidden" name="notification_id" value="<?= $notif['idNotificacao'] ?>">
                                                        <button type="submit" class="dropdown-item">
                                                            <i class="bi bi-check me-2"></i>Marcar como lida
                                                        </button>
                                                    </form>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                            <?php endif; ?>
                                            <li>
                                                <form method="POST" action="" class="mb-0">
                                                    <input type="hidden" name="delete_notification" value="1">
                                                    <input type="hidden" name="notification_id" value="<?= $notif['idNotificacao'] ?>">
                                                    <button type="submit" class="dropdown-item text-danger"
                                                            onclick="return confirm('Excluir esta notificação?')">
                                                        <i class="bi bi-trash me-2"></i>Excluir
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>

<?php
/**
 * Função para obter ícone baseado no tipo de notificação
 */
function getNotificationIcon($message) {
    if (strpos(strtolower($message), 'curtiu') !== false) {
        return 'bi-heart-fill';
    } elseif (strpos(strtolower($message), 'comentou') !== false) {
        return 'bi-chat-fill';
    } elseif (strpos(strtolower($message), 'respondeu') !== false) {
        return 'bi-reply-fill';
    } elseif (strpos(strtolower($message), 'melhor resposta') !== false) {
        return 'bi-star-fill';
    } elseif (strpos(strtolower($message), 'entrou no projeto') !== false) {
        return 'bi-person-plus-fill';
    } elseif (strpos(strtolower($message), 'seguir') !== false) {
        return 'bi-person-check-fill';
    } else {
        return 'bi-info-circle-fill';
    }
}
?>
