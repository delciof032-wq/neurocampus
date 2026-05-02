<?php
/**
 * Footer Compartilhado - NeuroCampus
 * Componente de rodapé para todas as páginas
 */
?>

            </main>
        </div>
    </div>
    
    <!-- Footer Principal -->
    <footer class="bg-dark text-light mt-5 py-4">
        <div class="container">
            <div class="row">
                <!-- Sobre NeuroCampus -->
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">
                        <i class="bi bi-mortarboard-fill me-2"></i>
                        NeuroCampus
                    </h5>
                    <p class="text-muted">
                        Rede social acadêmica conectando estudantes, professores e pesquisadores 
                        para compartilhar conhecimento, colaborar em projetos e construir o futuro juntos.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-light"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-linkedin fs-5"></i></a>
                        <a href="#" class="text-light"><i class="bi bi-instagram fs-5"></i></a>
                    </div>
                </div>
                
                <!-- Links Rápidos -->
                <div class="col-md-2 mb-4">
                    <h6 class="mb-3">Explorar</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="../public/index.php" class="text-muted text-decoration-none">Feed</a></li>
                        <li class="mb-2"><a href="../public/questions.php" class="text-muted text-decoration-none">Perguntas</a></li>
                        <li class="mb-2"><a href="../public/projects.php" class="text-muted text-decoration-none">Projetos</a></li>
                        <li class="mb-2"><a href="../public/opportunities.php" class="text-muted text-decoration-none">Oportunidades</a></li>
                        <li class="mb-2"><a href="../public/ranking.php" class="text-muted text-decoration-none">Ranking</a></li>
                    </ul>
                </div>
                
                <!-- Suporte -->
                <div class="col-md-2 mb-4">
                    <h6 class="mb-3">Suporte</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="../public/help.php" class="text-muted text-decoration-none">Ajuda</a></li>
                        <li class="mb-2"><a href="../public/terms.php" class="text-muted text-decoration-none">Termos de Uso</a></li>
                        <li class="mb-2"><a href="../public/privacy.php" class="text-muted text-decoration-none">Privacidade</a></li>
                        <li class="mb-2"><a href="../public/contact.php" class="text-muted text-decoration-none">Contato</a></li>
                        <li class="mb-2"><a href="../public/faq.php" class="text-muted text-decoration-none">FAQ</a></li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div class="col-md-4 mb-4">
                    <h6 class="mb-3">Receba Novidades</h6>
                    <p class="text-muted small">
                        Inscreva-se para receber atualizações sobre novos recursos e oportunidades.
                    </p>
                    <form class="mt-3">
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Seu email" required>
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-send"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            
            <hr class="my-4 border-secondary">
            
            <!-- Copyright -->
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-muted">
                        © <?= date('Y') ?> NeuroCampus. Todos os direitos reservados.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="text-muted">
                        Feito com <i class="bi bi-heart-fill text-danger"></i> para a comunidade acadêmica
                    </small>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Botão Voltar ao Topo -->
    <button id="backToTop" class="btn btn-primary position-fixed bottom-0 end-0 m-3 rounded-circle" style="display: none; z-index: 1000;">
        <i class="bi bi-arrow-up"></i>
    </button>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
    
    <!-- Script para voltar ao topo -->
    <script>
        // Back to top button
        const backToTopButton = document.getElementById('backToTop');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.style.display = 'block';
            } else {
                backToTopButton.style.display = 'none';
            }
        });
        
        backToTopButton.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        
        // Auto-hide alerts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                setTimeout(function() {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000);
            });
        });
        
        // Confirm actions
        function confirmAction(message) {
            return confirm(message || 'Tem certeza que deseja continuar?');
        }
        
        // Loading states for forms
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processando...';
                }
            });
        });
    </script>
</body>
</html>
