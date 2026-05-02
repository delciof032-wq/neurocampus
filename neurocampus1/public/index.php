<?php
/**
 * Página Principal (Feed) - NeuroCampus
 */

require_once __DIR__ . '/../shared/functions.php';
requireAuth(); // Proteger página

$page_title = 'Feed';

// Processar criação de post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_post'])) {
    require_once __DIR__ . '/../modules/posts/post_functions.php';
    
    $post = new Post();
    $conteudo = sanitizeInput($_POST['conteudo'] ?? '');
    
    // Processar upload de imagem se houver
    $imagem = null;
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $upload_result = uploadImage($_FILES['imagem'], '../assets/images/posts');
        if ($upload_result['success']) {
            $imagem = $upload_result['filename'];
        }
    }
    
    $result = $post->createPost(getCurrentUserId(), $conteudo, $imagem);
    
    $_SESSION['flash_message'] = $result['message'];
    $_SESSION['flash_type'] = $result['success'] ? 'success' : 'error';
    
    if ($result['success']) {
        redirect('index.php');
    }
}

// Obter posts do feed
require_once __DIR__ . '/../modules/posts/post_functions.php';
$post_obj = new Post();
$posts = $post_obj->getPosts(20);

// Obter informações do usuário atual
require_once __DIR__ . '/../modules/users/user_functions.php';
$user_obj = new User();
$current_user = $user_obj->getProfile(getCurrentUserId());
?>

<?php include __DIR__ . '/../shared/header.php'; ?>

<div class="py-4">
    <!-- Título da Página -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">
            <i class="bi bi-house-door me-2"></i>
            Feed de Notícias
        </h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPostModal">
            <i class="bi bi-plus-circle me-2"></i>
            Novo Post
        </button>
    </div>
    
    <!-- Caixa de Criação de Post -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="POST" action="" enctype="multipart/form-data" id="postForm">
                <div class="d-flex align-items-start">
                    <img src="../assets/images/default-avatar.png" alt="Perfil" 
                         class="rounded-circle me-3" width="48" height="48">
                    <div class="flex-grow-1">
                        <textarea class="form-control border-0" name="conteudo" 
                                  placeholder="O que você está pensando?" rows="3" required></textarea>
                        
                        <!-- Preview de Imagem -->
                        <div id="imagePreview" class="mt-3 d-none">
                            <img src="" alt="Preview" class="img-fluid rounded" style="max-height: 300px;">
                            <button type="button" class="btn btn-sm btn-danger mt-2" id="removeImage">
                                <i class="bi bi-trash"></i> Remover imagem
                            </button>
                        </div>
                        
                        <!-- Barra de Ações -->
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="btn-group">
                                <label class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-image"></i> Imagem
                                    <input type="file" name="imagem" accept="image/*" class="d-none" id="imageInput">
                                </label>
                                <button type="button" class="btn btn-outline-primary btn-sm" disabled>
                                    <i class="bi bi-geo-alt"></i> Localização
                                </button>
                                <button type="button" class="btn btn-outline-primary btn-sm" disabled>
                                    <i class="bi bi-people"></i> Marcar
                                </button>
                            </div>
                            
                            <button type="submit" name="create_post" class="btn btn-primary btn-sm">
                                <i class="bi bi-send"></i> Publicar
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Lista de Posts -->
    <div id="postsContainer">
        <?php if (empty($posts)): ?>
            <div class="text-center py-5">
                <i class="bi bi-chat-square-text display-1 text-muted"></i>
                <h4 class="mt-3">Nenhum post ainda</h4>
                <p class="text-muted">Seja o primeiro a compartilhar algo!</p>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="card shadow-sm mb-4" id="post_<?= $post['idPost'] ?>">
                    <div class="card-body">
                        <!-- Cabeçalho do Post -->
                        <div class="d-flex align-items-start mb-3">
                            <img src="../assets/images/default-avatar.png" alt="Perfil" 
                                 class="rounded-circle me-3" width="48" height="48">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?= htmlspecialchars($post['nome']) ?></h6>
                                        <small class="text-muted">
                                            <?= formatDate($post['data_criacao']) ?>
                                        </small>
                                    </div>
                                    
                                    <!-- Menu de Ações -->
                                    <?php if ($post['idUtilizador'] == getCurrentUserId()): ?>
                                        <div class="dropdown">
                                            <button class="btn btn-sm" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item text-danger" href="#" 
                                                       onclick="deletePost(<?= $post['idPost'] ?>)">
                                                        <i class="bi bi-trash me-2"></i> Excluir
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Conteúdo do Post -->
                        <div class="mb-3">
                            <p class="mb-0"><?= nl2br(htmlspecialchars($post['conteudo'])) ?></p>
                            
                            <?php if ($post['imagem']): ?>
                                <img src="../assets/images/posts/<?= $post['imagem'] ?>" 
                                     alt="Post image" class="img-fluid rounded mt-3">
                            <?php endif; ?>
                        </div>
                        
                        <!-- Barra de Interações -->
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-primary like-btn" 
                                        data-post-id="<?= $post['idPost'] ?>"
                                        <?= $post_obj->isLiked(getCurrentUserId(), $post['idPost']) ? 'disabled' : '' ?>>
                                    <i class="bi <?= $post_obj->isLiked(getCurrentUserId(), $post['idPost']) ? 'bi-heart-fill text-danger' : 'bi-heart' ?>"></i>
                                    <span class="like-count"><?= $post['curtidas'] ?></span>
                                </button>
                                
                                <button class="btn btn-sm btn-outline-primary comment-btn" 
                                        data-post-id="<?= $post['idPost'] ?>">
                                    <i class="bi bi-chat"></i>
                                    <span><?= $post['comentarios'] ?></span>
                                </button>
                                
                                <button class="btn btn-sm btn-outline-primary" disabled>
                                    <i class="bi bi-share"></i> Compartilhar
                                </button>
                            </div>
                        </div>
                        
                        <!-- Seção de Comentários -->
                        <div class="comments-section mt-3 d-none" id="comments_<?= $post['idPost'] ?>">
                            <hr>
                            
                            <!-- Formulário de Comentário -->
                            <form class="comment-form mb-3" data-post-id="<?= $post['idPost'] ?>">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="comment" 
                                           placeholder="Escreva um comentário..." required>
                                    <button class="btn btn-primary" type="submit">
                                        <i class="bi bi-send"></i>
                                    </button>
                                </div>
                            </form>
                            
                            <!-- Lista de Comentários -->
                            <div class="comments-list" id="comments_list_<?= $post['idPost'] ?>">
                                <!-- Comentários serão carregados via AJAX -->
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <!-- Botão Carregar Mais -->
    <div class="text-center mt-4">
        <button class="btn btn-outline-primary" id="loadMorePosts">
            <i class="bi bi-arrow-down-circle me-2"></i>
            Carregar mais posts
        </button>
    </div>
</div>

<?php include __DIR__ . '/../shared/footer.php'; ?>

<!-- Scripts específicos da página -->
<script>
let currentPage = 1;

// Preview de imagem
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').classList.remove('d-none');
            document.getElementById('imagePreview').querySelector('img').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

// Remover imagem
document.getElementById('removeImage').addEventListener('click', function() {
    document.getElementById('imagePreview').classList.add('d-none');
    document.getElementById('imageInput').value = '';
});

// Curtir post
document.querySelectorAll('.like-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const postId = this.dataset.postId;
        const icon = this.querySelector('i');
        const count = this.querySelector('.like-count');
        
        fetch('../modules/posts/like.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ post_id: postId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.action === 'liked') {
                    icon.classList.remove('bi-heart');
                    icon.classList.add('bi-heart-fill', 'text-danger');
                    count.textContent = parseInt(count.textContent) + 1;
                } else {
                    icon.classList.remove('bi-heart-fill', 'text-danger');
                    icon.classList.add('bi-heart');
                    count.textContent = parseInt(count.textContent) - 1;
                }
            }
        });
    });
});

// Toggle comentários
document.querySelectorAll('.comment-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const postId = this.dataset.postId;
        const commentsSection = document.getElementById('comments_' + postId);
        
        if (commentsSection.classList.contains('d-none')) {
            commentsSection.classList.remove('d-none');
            loadComments(postId);
        } else {
            commentsSection.classList.add('d-none');
        }
    });
});

// Carregar comentários
function loadComments(postId) {
    fetch(`../modules/posts/comments.php?post_id=${postId}`)
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('comments_list_' + postId);
            container.innerHTML = '';
            
            if (data.comments && data.comments.length > 0) {
                data.comments.forEach(comment => {
                    const commentHtml = `
                        <div class="d-flex mb-2">
                            <img src="../assets/images/default-avatar.png" alt="Perfil" 
                                 class="rounded-circle me-2" width="32" height="32">
                            <div class="flex-grow-1">
                                <div class="bg-light rounded p-2">
                                    <strong>${comment.nome}</strong>
                                    <p class="mb-0 small">${comment.conteudo}</p>
                                </div>
                                <small class="text-muted">${formatDate(comment.data_criacao)}</small>
                            </div>
                        </div>
                    `;
                    container.innerHTML += commentHtml;
                });
            } else {
                container.innerHTML = '<p class="text-muted">Nenhum comentário ainda.</p>';
            }
        });
}

// Enviar comentário
document.querySelectorAll('.comment-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const postId = this.dataset.postId;
        const comment = this.querySelector('input[name="comment"]').value;
        
        fetch('../modules/posts/add_comment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ 
                post_id: postId, 
                comment: comment 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.reset();
                loadComments(postId);
                
                // Atualizar contador de comentários
                const commentBtn = document.querySelector(`.comment-btn[data-post-id="${postId}"] span`);
                commentBtn.textContent = parseInt(commentBtn.textContent) + 1;
            }
        });
    });
});

// Excluir post
function deletePost(postId) {
    if (confirm('Tem certeza que deseja excluir este post?')) {
        fetch('../modules/posts/delete.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ post_id: postId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('post_' + postId).remove();
                showAlert('Post excluído com sucesso!', 'success');
            }
        });
    }
}

// Carregar mais posts
document.getElementById('loadMorePosts').addEventListener('click', function() {
    currentPage++;
    
    fetch(`../modules/posts/load_more.php?page=${currentPage}`)
        .then(response => response.json())
        .then(data => {
            if (data.posts && data.posts.length > 0) {
                const container = document.getElementById('postsContainer');
                data.posts.forEach(post => {
                    // Adicionar lógica para renderizar posts aqui
                });
            } else {
                this.style.display = 'none';
            }
        });
});
</script>
