<?php
/**
 * Funções Compartilhadas - NeuroCampus
 * Funções utilitárias usadas em todo o sistema
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Inicializar sessão segura
 */
function secureSessionStart() {
    if (!session_id()) {
        session_start();
    }
}

/**
 * Verificar se usuário está logado
 */
function isLoggedIn() {
    secureSessionStart();
    return isset($_SESSION['idUtilizador']);
}

/**
 * Proteger página - redirecionar se não estiver logado
 */
function requireAuth() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

/**
 * Obter ID do usuário logado
 */
function getCurrentUserId() {
    secureSessionStart();
    return $_SESSION['idUtilizador'] ?? null;
}

/**
 * Obter nome do usuário logado
 */
function getCurrentUserName() {
    secureSessionStart();
    return $_SESSION['nome'] ?? 'Visitante';
}

/**
 * Redirecionar para página
 */
function redirect($url) {
    header("Location: $url");
    exit();
}

/**
 * Formatar data para exibição
 */
function formatDate($date) {
    $timestamp = strtotime($date);
    $now = time();
    $diff = $now - $timestamp;
    
    if ($diff < 60) {
        return "Agora";
    } elseif ($diff < 3600) {
        return floor($diff / 60) . " min atrás";
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . " horas atrás";
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . " dias atrás";
    } else {
        return date('d/m/Y', $timestamp);
    }
}

/**
 * Limitar texto
 */
function limitText($text, $limit = 100) {
    if (strlen($text) <= $limit) {
        return $text;
    }
    return substr($text, 0, $limit) . "...";
}

/**
 * Gerar URL amigável
 */
function slugify($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text;
}

/**
 * Validar upload de imagem
 */
function validateImageUpload($file) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowed_types)) {
        return ['success' => false, 'message' => 'Tipo de arquivo não permitido'];
    }
    
    if ($file['size'] > $max_size) {
        return ['success' => false, 'message' => 'Arquivo muito grande (máx 5MB)'];
    }
    
    return ['success' => true];
}

/**
 * Fazer upload de imagem
 */
function uploadImage($file, $destination_folder) {
    $validation = validateImageUpload($file);
    if (!$validation['success']) {
        return $validation;
    }
    
    // Criar pasta se não existir
    if (!is_dir($destination_folder)) {
        mkdir($destination_folder, 0755, true);
    }
    
    // Gerar nome único
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $extension;
    $destination = $destination_folder . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Erro ao fazer upload'];
}

/**
 * Exibir mensagem de alerta
 */
function showAlert($message, $type = 'info') {
    $alert_class = [
        'success' => 'alert-success',
        'error' => 'alert-danger',
        'warning' => 'alert-warning',
        'info' => 'alert-info'
    ];
    
    $class = $alert_class[$type] ?? 'alert-info';
    
    return "<div class='alert $class alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
            </div>";
}

/**
 Paginação
 */
function paginate($total_items, $items_per_page, $current_page, $url_pattern) {
    $total_pages = ceil($total_items / $items_per_page);
    $current_page = max(1, min($current_page, $total_pages));
    
    $html = '<nav><ul class="pagination justify-content-center">';
    
    // Botão anterior
    if ($current_page > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . sprintf($url_pattern, $current_page - 1) . '">Anterior</a></li>';
    }
    
    // Números das páginas
    $start = max(1, $current_page - 2);
    $end = min($total_pages, $current_page + 2);
    
    for ($i = $start; $i <= $end; $i++) {
        $active = $i == $current_page ? 'active' : '';
        $html .= '<li class="page-item ' . $active . '"><a class="page-link" href="' . sprintf($url_pattern, $i) . '">' . $i . '</a></li>';
    }
    
    // Botão próximo
    if ($current_page < $total_pages) {
        $html .= '<li class="page-item"><a class="page-link" href="' . sprintf($url_pattern, $current_page + 1) . '">Próximo</a></li>';
    }
    
    $html .= '</ul></nav>';
    
    return $html;
}

/**
 * Obter configuração do sistema
 */
function getSetting($key, $default = null) {
    // Aqui você pode implementar um sistema de configurações
    // Por enquanto, retorna valores padrão
    $settings = [
        'site_name' => 'NeuroCampus',
        'site_description' => 'Rede Social Acadêmica',
        'max_file_size' => 5242880, // 5MB
        'posts_per_page' => 20,
        'comments_per_page' => 10
    ];
    
    return $settings[$key] ?? $default;
}

/**
 * Gerar token CSRF
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verificar token CSRF
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Limpar input de usuários
 */
function cleanInput($input) {
    if (is_array($input)) {
        return array_map('cleanInput', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Debug - mostrar variáveis (apenas em desenvolvimento)
 */
function debug($var) {
    if (defined('DEBUG') && DEBUG) {
        echo '<pre>';
        var_dump($var);
        echo '</pre>';
    }
}

/**
 * Obter IP do usuário
 */
function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

/**
 * Verificar se requisição é AJAX
 */
function isAjaxRequest() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Converter bytes para formato legível
 */
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    
    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, $precision) . ' ' . $units[$i];
}
?>
