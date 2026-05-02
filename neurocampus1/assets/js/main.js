/**
 * JavaScript Principal - NeuroCampus
 * Rede Social Acadêmica
 */

// ===== VARIÁVEIS GLOBAIS =====
const API_BASE = '../modules/api/';
let currentUser = null;
let notifications = [];

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

function initializeApp() {
    // Verificar autenticação
    checkAuthentication();
    
    // Inicializar componentes
    initializeTooltips();
    initializeModals();
    initializeForms();
    initializeNotifications();
    
    // Configurar event listeners globais
    setupGlobalEventListeners();
    
    // Carregar dados do usuário se estiver logado
    if (isLoggedIn()) {
        loadCurrentUser();
        loadNotifications();
    }
}

// ===== AUTENTICAÇÃO =====
function isLoggedIn() {
    return document.body.classList.contains('logged-in') || 
           localStorage.getItem('neurocampus_token') !== null;
}

function checkAuthentication() {
    const token = localStorage.getItem('neurocampus_token');
    if (token) {
        // Validar token com o servidor
        validateToken(token);
    }
}

async function validateToken(token) {
    try {
        const response = await fetch(`${API_BASE}auth/validate.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Authorization': `Bearer ${token}`
            }
        });
        
        if (response.ok) {
            const data = await response.json();
            if (data.valid) {
                currentUser = data.user;
                document.body.classList.add('logged-in');
            } else {
                logout();
            }
        } else {
            logout();
        }
    } catch (error) {
        console.error('Erro ao validar token:', error);
        logout();
    }
}

function logout() {
    localStorage.removeItem('neurocampus_token');
    sessionStorage.clear();
    currentUser = null;
    document.body.classList.remove('logged-in');
    
    if (window.location.pathname !== '/public/login.php') {
        window.location.href = 'login.php';
    }
}

// ===== CARREGAMENTO DE DADOS =====
async function loadCurrentUser() {
    try {
        const response = await fetch(`${API_BASE}user/profile.php`, {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('neurocampus_token')}`
            }
        });
        
        if (response.ok) {
            currentUser = await response.json();
            updateUserInterface();
        }
    } catch (error) {
        console.error('Erro ao carregar usuário:', error);
    }
}

async function loadNotifications() {
    try {
        const response = await fetch(`${API_BASE}notifications/list.php`, {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('neurocampus_token')}`
            }
        });
        
        if (response.ok) {
            notifications = await response.json();
            updateNotificationsUI();
        }
    } catch (error) {
        console.error('Erro ao carregar notificações:', error);
    }
}

// ===== ATUALIZAÇÃO DE INTERFACE =====
function updateUserInterface() {
    if (!currentUser) return;
    
    // Atualizar nome do usuário no header
    const userNameElements = document.querySelectorAll('.current-user-name');
    userNameElements.forEach(element => {
        element.textContent = currentUser.nome;
    });
    
    // Atualizar foto de perfil
    const avatarElements = document.querySelectorAll('.user-avatar');
    avatarElements.forEach(element => {
        element.src = currentUser.foto_perfil || '../assets/images/default-avatar.png';
    });
}

function updateNotificationsUI() {
    const unreadCount = notifications.filter(n => !n.lida).length;
    const badgeElements = document.querySelectorAll('.notification-badge');
    
    badgeElements.forEach(badge => {
        if (unreadCount > 0) {
            badge.textContent = unreadCount > 99 ? '99+' : unreadCount;
            badge.style.display = 'inline-block';
        } else {
            badge.style.display = 'none';
        }
    });
}

// ===== INICIALIZAÇÃO DE COMPONENTES =====
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

function initializeModals() {
    // Configurar modais globais
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.addEventListener('show.bs.modal', function (event) {
            // Resetar formulários ao abrir modal
            const form = modal.querySelector('form');
            if (form) {
                form.reset();
            }
        });
    });
}

function initializeForms() {
    // Adicionar validação a todos os formulários
    const forms = document.querySelectorAll('form[data-validate]');
    forms.forEach(form => {
        form.addEventListener('submit', handleFormSubmit);
    });
}

function initializeNotifications() {
    // Configurar dropdown de notificações
    const notificationDropdown = document.getElementById('notificationDropdown');
    if (notificationDropdown) {
        notificationDropdown.addEventListener('shown.bs.dropdown', function () {
            // Marcar notificações como lidas
            markNotificationsAsRead();
        });
    }
}

// ===== EVENT LISTENERS GLOBAIS =====
function setupGlobalEventListeners() {
    // Auto-save em campos de texto
    const textareas = document.querySelectorAll('textarea[data-auto-save]');
    textareas.forEach(textarea => {
        let saveTimeout;
        textarea.addEventListener('input', function() {
            clearTimeout(saveTimeout);
            saveTimeout = setTimeout(() => {
                autoSave(this);
            }, 2000);
        });
    });
    
    // Confirmação para ações destrutivas
    const deleteButtons = document.querySelectorAll('[data-confirm]');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const message = this.dataset.confirm || 'Tem certeza que deseja continuar?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
    
    // Upload de arquivos
    const fileInputs = document.querySelectorAll('input[type="file"][data-preview]');
    fileInputs.forEach(input => {
        input.addEventListener('change', handleFilePreview);
    });
    
    // Scroll infinito
    const scrollContainers = document.querySelectorAll('[data-infinite-scroll]');
    scrollContainers.forEach(container => {
        container.addEventListener('scroll', handleInfiniteScroll);
    });
}

// ===== MANIPULAÇÃO DE FORMULÁRIOS =====
async function handleFormSubmit(event) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Desabilitar botão e mostrar loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processando...';
    
    try {
        const formData = new FormData(form);
        const submitData = Object.fromEntries(formData.entries());
        
        // Adicionar token de autenticação se existir
        if (isLoggedIn()) {
            submitData.token = localStorage.getItem('neurocampus_token');
        }
        
        const response = await fetch(form.action || `${API_BASE}submit.php`, {
            method: form.method || 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(submitData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert(result.message || 'Operação realizada com sucesso!', 'success');
            
            // Fechar modal se estiver em um
            const modal = form.closest('.modal');
            if (modal) {
                bootstrap.Modal.getInstance(modal).hide();
            }
            
            // Recarregar dados ou redirecionar
            if (result.reload) {
                window.location.reload();
            } else if (result.redirect) {
                window.location.href = result.redirect;
            } else {
                form.reset();
            }
        } else {
            showAlert(result.message || 'Ocorreu um erro. Tente novamente.', 'error');
        }
    } catch (error) {
        console.error('Erro no formulário:', error);
        showAlert('Ocorreu um erro. Tente novamente.', 'error');
    } finally {
        // Restaurar botão
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
}

// ===== UPLOAD DE ARQUIVOS =====
function handleFilePreview(event) {
    const input = event.target;
    const previewContainer = document.getElementById(input.dataset.preview);
    
    if (!previewContainer) return;
    
    const file = input.files[0];
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewContainer.innerHTML = `
                <img src="${e.target.result}" alt="Preview" class="img-fluid rounded">
                <button type="button" class="btn btn-sm btn-danger mt-2" onclick="removeFilePreview('${input.dataset.preview}')">
                    <i class="bi bi-trash"></i> Remover
                </button>
            `;
            previewContainer.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}

function removeFilePreview(previewId) {
    const previewContainer = document.getElementById(previewId);
    if (previewContainer) {
        previewContainer.innerHTML = '';
        previewContainer.style.display = 'none';
    }
    
    // Limpar input
    const input = document.querySelector(`[data-preview="${previewId}"]`);
    if (input) {
        input.value = '';
    }
}

// ===== AUTO-SAVE =====
async function autoSave(element) {
    const data = {
        field: element.name,
        value: element.value,
        token: localStorage.getItem('neurocampus_token')
    };
    
    try {
        const response = await fetch(`${API_BASE}autosave.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        if (response.ok) {
            // Mostrar indicador de salvo
            showSaveIndicator(element, true);
        }
    } catch (error) {
        console.error('Erro no auto-save:', error);
        showSaveIndicator(element, false);
    }
}

function showSaveIndicator(element, success) {
    const indicator = document.createElement('span');
    indicator.className = `badge ${success ? 'bg-success' : 'bg-danger'} ms-2`;
    indicator.textContent = success ? 'Salvo' : 'Erro';
    
    element.parentNode.appendChild(indicator);
    
    setTimeout(() => {
        indicator.remove();
    }, 2000);
}

// ===== NOTIFICAÇÕES =====
async function markNotificationsAsRead() {
    try {
        await fetch(`${API_BASE}notifications/read_all.php`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('neurocampus_token')}`
            }
        });
        
        // Atualizar UI
        notifications.forEach(n => n.lida = true);
        updateNotificationsUI();
    } catch (error) {
        console.error('Erro ao marcar notificações como lidas:', error);
    }
}

// ===== SCROLL INFINITO =====
function handleInfiniteScroll(event) {
    const container = event.target;
    
    if (container.scrollTop + container.clientHeight >= container.scrollHeight - 100) {
        const nextPage = parseInt(container.dataset.page || 1) + 1;
        loadMoreContent(container, nextPage);
    }
}

async function loadMoreContent(container, page) {
    const url = container.dataset.url;
    if (!url) return;
    
    // Evitar múltiplas requisições
    if (container.dataset.loading === 'true') return;
    
    container.dataset.loading = 'true';
    
    try {
        const response = await fetch(`${url}?page=${page}`);
        const html = await response.text();
        
        if (html.trim()) {
            container.insertAdjacentHTML('beforeend', html);
            container.dataset.page = page;
        }
    } catch (error) {
        console.error('Erro ao carregar mais conteúdo:', error);
    } finally {
        container.dataset.loading = 'false';
    }
}

// ===== UTILITÁRIOS =====
function showAlert(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alertDiv);
    
    // Auto-remover após 5 segundos
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.parentNode.removeChild(alertDiv);
        }
    }, 5000);
}

function formatBytes(bytes, decimals = 2) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const dm = decimals < 0 ? 0 : decimals;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];
    
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
}

function formatDate(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diff = now - date;
    
    const seconds = Math.floor(diff / 1000);
    const minutes = Math.floor(seconds / 60);
    const hours = Math.floor(minutes / 60);
    const days = Math.floor(hours / 24);
    
    if (days > 7) {
        return date.toLocaleDateString('pt-BR');
    } else if (days > 0) {
        return `há ${days} dia${days > 1 ? 's' : ''}`;
    } else if (hours > 0) {
        return `há ${hours} hora${hours > 1 ? 's' : ''}`;
    } else if (minutes > 0) {
        return `há ${minutes} minuto${minutes > 1 ? 's' : ''}`;
    } else {
        return 'agora';
    }
}

function truncateText(text, maxLength) {
    if (text.length <= maxLength) return text;
    return text.substring(0, maxLength) + '...';
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// ===== EXPORTAÇÕES =====
window.NeuroCampus = {
    showAlert,
    formatDate,
    truncateText,
    formatBytes,
    logout,
    loadCurrentUser,
    loadNotifications,
    handleFilePreview,
    removeFilePreview
};
