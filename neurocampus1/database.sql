-- =====================================================
-- NEUROCAMPUS - REDE SOCIAL ACADÊMICA
-- Estrutura completa da base de dados
-- =====================================================

-- Criar banco de dados
CREATE DATABASE IF NOT EXISTS bdNeurocampus
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE bdNeurocampus;

-- =====================================================
-- TABELA DE USUÁRIOS
-- =====================================================
CREATE TABLE tbUtilizadores (
    idUtilizador INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    palavra_passe VARCHAR(255) NOT NULL,
    curso VARCHAR(100),
    biografia TEXT,
    foto_perfil VARCHAR(255),
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_nome (nome)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE CURSOS
-- =====================================================
CREATE TABLE tbCursos (
    idCurso INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    descricao TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE USUÁRIO CURSOS (RELACIONAMENTO)
-- =====================================================
CREATE TABLE tbUtilizadorCursos (
    idUtilizadorCurso INT AUTO_INCREMENT PRIMARY KEY,
    idUtilizador INT NOT NULL,
    idCurso INT NOT NULL,
    data_inicio DATE,
    data_fim DATE,
    ativo BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    FOREIGN KEY (idCurso) REFERENCES tbCursos(idCurso) ON DELETE CASCADE,
    UNIQUE KEY unique_user_course (idUtilizador, idCurso)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE SKILLS (COMPETÊNCIAS)
-- =====================================================
CREATE TABLE tbSkills (
    idSkill INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    categoria VARCHAR(50),
    descricao TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_categoria (categoria)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE USUÁRIO SKILLS (RELACIONAMENTO)
-- =====================================================
CREATE TABLE tbUtilizadorSkills (
    idUtilizadorSkill INT AUTO_INCREMENT PRIMARY KEY,
    idUtilizador INT NOT NULL,
    idSkill INT NOT NULL,
    nivel ENUM('iniciante', 'intermedio', 'avancado') DEFAULT 'iniciante',
    data_adicionada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    FOREIGN KEY (idSkill) REFERENCES tbSkills(idSkill) ON DELETE CASCADE,
    UNIQUE KEY unique_user_skill (idUtilizador, idSkill)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE POSTS (FEED)
-- =====================================================
CREATE TABLE tbPosts (
    idPost INT AUTO_INCREMENT PRIMARY KEY,
    idUtilizador INT NOT NULL,
    conteudo TEXT NOT NULL,
    imagem VARCHAR(255),
    tipo ENUM('texto', 'imagem', 'link') DEFAULT 'texto',
    link_url VARCHAR(500),
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ativo BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    INDEX idx_usuario (idUtilizador),
    INDEX idx_data_criacao (data_criacao),
    INDEX idx_ativo (ativo)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE CURTIDAS (LIKES)
-- =====================================================
CREATE TABLE tbCurtidas (
    idCurtida INT AUTO_INCREMENT PRIMARY KEY,
    idUtilizador INT NOT NULL,
    idPost INT NOT NULL,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    FOREIGN KEY (idPost) REFERENCES tbPosts(idPost) ON DELETE CASCADE,
    UNIQUE KEY unique_user_post_like (idUtilizador, idPost)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE COMENTÁRIOS
-- =====================================================
CREATE TABLE tbComentarios (
    idComentario INT AUTO_INCREMENT PRIMARY KEY,
    idPost INT NOT NULL,
    idUtilizador INT NOT NULL,
    conteudo TEXT NOT NULL,
    idComentarioPai INT NULL, -- Para respostas aninhadas
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ativo BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (idPost) REFERENCES tbPosts(idPost) ON DELETE CASCADE,
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    FOREIGN KEY (idComentarioPai) REFERENCES tbComentarios(idComentario) ON DELETE CASCADE,
    INDEX idx_post (idPost),
    INDEX idx_usuario (idUtilizador),
    INDEX idx_pai (idComentarioPai),
    INDEX idx_data_criacao (data_criacao)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE PERGUNTAS (FÓRUM)
-- =====================================================
CREATE TABLE tbPerguntas (
    idPergunta INT AUTO_INCREMENT PRIMARY KEY,
    idUtilizador INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    conteudo TEXT NOT NULL,
    categoria VARCHAR(100),
    tags VARCHAR(500),
    visualizacoes INT DEFAULT 0,
    status ENUM('aberta', 'resolvida', 'fechada') DEFAULT 'aberta',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ativa BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    INDEX idx_usuario (idUtilizador),
    INDEX idx_categoria (categoria),
    INDEX idx_status (status),
    INDEX idx_data_criacao (data_criacao),
    FULLTEXT idx_busca (titulo, conteudo)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE RESPOSTAS
-- =====================================================
CREATE TABLE tbRespostas (
    idResposta INT AUTO_INCREMENT PRIMARY KEY,
    idPergunta INT NOT NULL,
    idUtilizador INT NOT NULL,
    conteudo TEXT NOT NULL,
    melhor_resposta BOOLEAN DEFAULT FALSE,
    votos INT DEFAULT 0,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ativa BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (idPergunta) REFERENCES tbPerguntas(idPergunta) ON DELETE CASCADE,
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    INDEX idx_pergunta (idPergunta),
    INDEX idx_usuario (idUtilizador),
    INDEX idx_melhor_resposta (melhor_resposta),
    INDEX idx_votos (votos),
    INDEX idx_data_criacao (data_criacao)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE VOTOS EM RESPOSTAS
-- =====================================================
CREATE TABLE tbVotosRespostas (
    idVotoResposta INT AUTO_INCREMENT PRIMARY KEY,
    idResposta INT NOT NULL,
    idUtilizador INT NOT NULL,
    tipo ENUM('positivo', 'negativo') NOT NULL,
    data_voto TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (idResposta) REFERENCES tbRespostas(idResposta) ON DELETE CASCADE,
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    UNIQUE KEY unique_user_response_vote (idResposta, idUtilizador)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE PROJETOS
-- =====================================================
CREATE TABLE tbProjetos (
    idProjeto INT AUTO_INCREMENT PRIMARY KEY,
    idDono INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    categoria VARCHAR(100),
    tecnologias VARCHAR(500),
    estado ENUM('aberto', 'em_andamento', 'concluido', 'cancelado') DEFAULT 'aberto',
    tipo ENUM('academic', 'pessoal', 'comercial') DEFAULT 'academic',
    max_membros INT DEFAULT 10,
    data_inicio DATE,
    data_fim_prevista DATE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    ativo BOOLEAN DEFAULT TRUE,
    
    FOREIGN KEY (idDono) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    INDEX idx_dono (idDono),
    INDEX idx_categoria (categoria),
    INDEX idx_estado (estado),
    INDEX idx_tipo (tipo),
    INDEX idx_data_criacao (data_criacao),
    FULLTEXT idx_busca (titulo, descricao)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE MEMBROS DOS PROJETOS
-- =====================================================
CREATE TABLE tbMembrosProjeto (
    idMembroProjeto INT AUTO_INCREMENT PRIMARY KEY,
    idProjeto INT NOT NULL,
    idUtilizador INT NOT NULL,
    funcao ENUM('membro', 'admin', 'moderador') DEFAULT 'membro',
    status ENUM('pendente', 'aceito', 'rejeitado') DEFAULT 'pendente',
    data_entrada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_saida TIMESTAMP NULL,
    
    FOREIGN KEY (idProjeto) REFERENCES tbProjetos(idProjeto) ON DELETE CASCADE,
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    UNIQUE KEY unique_project_user (idProjeto, idUtilizador),
    INDEX idx_projeto (idProjeto),
    INDEX idx_usuario (idUtilizador),
    INDEX idx_funcao (funcao),
    INDEX idx_status (status)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE NOTIFICAÇÕES
-- =====================================================
CREATE TABLE tbNotificacoes (
    idNotificacao INT AUTO_INCREMENT PRIMARY KEY,
    idUtilizador INT NOT NULL,
    tipo ENUM('curtida', 'comentario', 'resposta', 'melhor_resposta', 'novo_membro', 'seguir', 'sistema') NOT NULL,
    mensagem TEXT NOT NULL,
    link VARCHAR(500),
    idEntidade INT, -- ID da entidade relacionada (post, pergunta, projeto, etc.)
    tipoEntidade VARCHAR(50), -- Tipo da entidade (post, pergunta, projeto, etc.)
    lida BOOLEAN DEFAULT FALSE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    INDEX idx_usuario (idUtilizador),
    INDEX idx_lida (lida),
    INDEX idx_tipo (tipo),
    INDEX idx_data_criacao (data_criacao)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE OPORTUNIDADES
-- =====================================================
CREATE TABLE tbOportunidades (
    idOportunidade INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT NOT NULL,
    categoria ENUM('estagio', 'emprego', 'voluntario', 'pesquisa', 'outro') NOT NULL,
    empresa VARCHAR(100),
    localizacao VARCHAR(200),
    remuneracao VARCHAR(100),
    requisitos TEXT,
    link VARCHAR(500),
    data_expiracao DATE,
    idUtilizador INT, -- Usuário que postou
    status ENUM('ativa', 'encerrada', 'pausada') DEFAULT 'ativa',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE SET NULL,
    INDEX idx_categoria (categoria),
    INDEX idx_status (status),
    INDEX idx_data_expiracao (data_expiracao),
    INDEX idx_data_criacao (data_criacao),
    FULLTEXT idx_busca (titulo, descricao)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE REPUTAÇÃO (RANKING)
-- =====================================================
CREATE TABLE tbReputacao (
    idReputacao INT AUTO_INCREMENT PRIMARY KEY,
    idUtilizador INT UNIQUE NOT NULL,
    pontos INT DEFAULT 0,
    nivel VARCHAR(50) DEFAULT 'Iniciante',
    posicao_ranking INT,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    INDEX idx_pontos (pontos DESC),
    INDEX idx_ranking (posicao_ranking)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE HISTÓRICO DE REPUTAÇÃO
-- =====================================================
CREATE TABLE tbHistoricoReputacao (
    idHistoricoReputacao INT AUTO_INCREMENT PRIMARY KEY,
    idUtilizador INT NOT NULL,
    acao VARCHAR(100) NOT NULL,
    pontos INT NOT NULL,
    motivo VARCHAR(255),
    idEntidadeRelacionada INT,
    tipoEntidadeRelacionada VARCHAR(50),
    data_acao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    INDEX idx_usuario (idUtilizador),
    INDEX idx_data_acao (data_acao)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE SEGUIDORES (SEGUINDO)
-- =====================================================
CREATE TABLE tbSeguidores (
    idSeguidor INT AUTO_INCREMENT PRIMARY KEY,
    idSeguidor INT NOT NULL, -- Quem segue
    idSeguindo INT NOT NULL, -- Quem é seguido
    data_seguimento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (idSeguidor) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    FOREIGN KEY (idSeguindo) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    UNIQUE KEY unique_follow (idSeguidor, idSeguindo),
    INDEX idx_seguidor (idSeguidor),
    INDEX idx_seguindo (idSeguindo)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE MENSAGENS PRIVADAS
-- =====================================================
CREATE TABLE tbMensagens (
    idMensagem INT AUTO_INCREMENT PRIMARY KEY,
    idRemetente INT NOT NULL,
    idDestinatario INT NOT NULL,
    assunto VARCHAR(255),
    conteudo TEXT NOT NULL,
    lida BOOLEAN DEFAULT FALSE,
    lida_data TIMESTAMP NULL,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (idRemetente) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    FOREIGN KEY (idDestinatario) REFERENCES tbUtilizadores(idUtilizador) ON DELETE CASCADE,
    INDEX idx_remetente (idRemetente),
    INDEX idx_destinatario (idDestinatario),
    INDEX idx_lida (lida),
    INDEX idx_data_envio (data_envio)
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE CONFIGURAÇÕES DO SISTEMA
-- =====================================================
CREATE TABLE tbConfiguracoes (
    idConfiguracao INT AUTO_INCREMENT PRIMARY KEY,
    chave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    descricao VARCHAR(255),
    tipo ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- TABELA DE LOGS DO SISTEMA
-- =====================================================
CREATE TABLE tbLogs (
    idLog INT AUTO_INCREMENT PRIMARY KEY,
    idUtilizador INT,
    acao VARCHAR(100) NOT NULL,
    tabela VARCHAR(100),
    idRegistro INT,
    ip VARCHAR(45),
    user_agent TEXT,
    data_log TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (idUtilizador) REFERENCES tbUtilizadores(idUtilizador) ON DELETE SET NULL,
    INDEX idx_usuario (idUtilizador),
    INDEX idx_acao (acao),
    INDEX idx_data_log (data_log)
) ENGINE=InnoDB;

-- =====================================================
-- INSERÇÃO DE DADOS INICIAIS
-- =====================================================

-- Cursos populares
INSERT INTO tbCursos (nome, descricao) VALUES
('Engenharia de Software', 'Curso de Engenharia de Software com foco em desenvolvimento de sistemas'),
('Ciência da Computação', 'Curso de Ciência da Computação com ênfase em teoria e prática'),
('Engenharia Elétrica', 'Curso de Engenharia Elétrica com foco em sistemas elétricos'),
('Engenharia Mecânica', 'Curso de Engenharia Mecânica com foco em projetos mecânicos'),
('Administração', 'Curso de Administração com foco em gestão empresarial'),
('Medicina', 'Curso de Medicina com foco em saúde humana'),
('Direito', 'Curso de Direito com foco em legislação'),
('Psicologia', 'Curso de Psicologia com foco em comportamento humano'),
('Sistemas de Informação', 'Curso de Sistemas de Informação com foco em tecnologia'),
('Matemática', 'Curso de Matemática com foco em ciências exatas');

-- Skills populares
INSERT INTO tbSkills (nome, categoria, descricao) VALUES
('PHP', 'Programação', 'Linguagem de programação para desenvolvimento web'),
('JavaScript', 'Programação', 'Linguagem de programação para frontend e backend'),
('Python', 'Programação', 'Linguagem de programação versátil e poderosa'),
('Java', 'Programação', 'Linguagem de programação orientada a objetos'),
('HTML/CSS', 'Frontend', 'Tecnologias para desenvolvimento web frontend'),
('React', 'Frontend', 'Biblioteca JavaScript para interfaces de usuário'),
('Node.js', 'Backend', 'Runtime JavaScript para desenvolvimento backend'),
('MySQL', 'Banco de Dados', 'Sistema de gerenciamento de banco de dados relacional'),
('MongoDB', 'Banco de Dados', 'Banco de dados NoSQL orientado a documentos'),
('Git', 'Ferramentas', 'Sistema de controle de versão distribuído'),
('Docker', 'Ferramentas', 'Plataforma de contêineres para aplicações'),
('AWS', 'Cloud', 'Serviços de nuvem da Amazon'),
('Machine Learning', 'IA', 'Aprendizado de máquina e inteligência artificial'),
('UI/UX Design', 'Design', 'Design de interface e experiência do usuário'),
('Scrum', 'Metodologia', 'Framework ágil para gestão de projetos'),
('Marketing Digital', 'Marketing', 'Marketing em canais digitais'),
('Análise de Dados', 'Dados', 'Análise e interpretação de dados complexos'),
('Redes', 'Infraestrutura', 'Configuração e manutenção de redes de computadores'),
('Segurança', 'Segurança', 'Segurança da informação e cibersegurança');

-- Configurações do sistema
INSERT INTO tbConfiguracoes (chave, valor, descricao, tipo) VALUES
('site_name', 'NeuroCampus', 'Nome do site', 'string'),
('site_description', 'Rede Social Acadêmica', 'Descrição do site', 'string'),
('max_file_size', '5242880', 'Tamanho máximo de arquivo em bytes', 'number'),
('posts_per_page', '20', 'Número de posts por página', 'number'),
('comments_per_page', '10', 'Número de comentários por página', 'number'),
('enable_registration', 'true', 'Habilitar novos registros', 'boolean'),
('require_email_verification', 'false', 'Exigir verificação de email', 'boolean'),
('maintenance_mode', 'false', 'Modo de manutenção', 'boolean');

-- =====================================================
-- VIEWS PARA CONSULTAS OTIMIZADAS
-- =====================================================

-- View para estatísticas de usuários
CREATE VIEW vwEstatisticasUsuarios AS
SELECT 
    u.idUtilizador,
    u.nome,
    u.email,
    u.data_criacao,
    COALESCE(r.pontos, 0) as pontos_reputacao,
    COALESCE(r.nivel, 'Iniciante') as nivel_reputacao,
    COALESCE(post_count.total_posts, 0) as total_posts,
    COALESCE(question_count.total_questions, 0) as total_questions,
    COALESCE(answer_count.total_answers, 0) as total_answers,
    COALESCE(followers_count.total_followers, 0) as total_seguidores,
    COALESCE(following_count.total_following, 0) as total_seguindo
FROM tbUtilizadores u
LEFT JOIN tbReputacao r ON u.idUtilizador = r.idUtilizador
LEFT JOIN (
    SELECT idUtilizador, COUNT(*) as total_posts
    FROM tbPosts WHERE ativo = 1
    GROUP BY idUtilizador
) post_count ON u.idUtilizador = post_count.idUtilizador
LEFT JOIN (
    SELECT idUtilizador, COUNT(*) as total_questions
    FROM tbPerguntas WHERE ativa = 1
    GROUP BY idUtilizador
) question_count ON u.idUtilizador = question_count.idUtilizador
LEFT JOIN (
    SELECT idUtilizador, COUNT(*) as total_answers
    FROM tbRespostas WHERE ativa = 1
    GROUP BY idUtilizador
) answer_count ON u.idUtilizador = answer_count.idUtilizador
LEFT JOIN (
    idSeguindo, COUNT(*) as total_followers
    FROM tbSeguidores
    GROUP BY idSeguindo
) followers_count ON u.idUtilizador = followers_count.idSeguindo
LEFT JOIN (
    idSeguidor, COUNT(*) as total_following
    FROM tbSeguidores
    GROUP BY idSeguidor
) following_count ON u.idUtilizador = following_count.idSeguidor;

-- View para posts com estatísticas
CREATE VIEW vwPostsComEstatisticas AS
SELECT 
    p.*,
    u.nome as nome_usuario,
    u.foto_perfil,
    COALESCE(likes_count.total_likes, 0) as total_curtidas,
    COALESCE(comments_count.total_comments, 0) as total_comentarios
FROM tbPosts p
JOIN tbUtilizadores u ON p.idUtilizador = u.idUtilizador
LEFT JOIN (
    SELECT idPost, COUNT(*) as total_likes
    FROM tbCurtidas
    GROUP BY idPost
) likes_count ON p.idPost = likes_count.idPost
LEFT JOIN (
    SELECT idPost, COUNT(*) as total_comments
    FROM tbComentarios WHERE ativo = 1
    GROUP BY idPost
) comments_count ON p.idPost = comments_count.idPost
WHERE p.ativo = 1;

-- =====================================================
-- TRIGGERS PARA ATUALIZAÇÃO AUTOMÁTICA
-- =====================================================

-- Trigger para criar reputação ao criar usuário
DELIMITER //
CREATE TRIGGER tr_criar_reputacao_usuario
AFTER INSERT ON tbUtilizadores
FOR EACH ROW
BEGIN
    INSERT INTO tbReputacao (idUtilizador, pontos, nivel)
    VALUES (NEW.idUtilizador, 0, 'Iniciante');
END//
DELIMITER ;

-- Trigger para atualizar reputação em postagens
DELIMITER //
CREATE TRIGGER tr_atualizar_reputacao_post
AFTER INSERT ON tbPosts
FOR EACH ROW
BEGIN
    INSERT INTO tbHistoricoReputacao (idUtilizador, acao, pontos, motivo, idEntidadeRelacionada, tipoEntidadeRelacionada)
    VALUES (NEW.idUtilizador, 'post', 5, 'Criou um novo post', NEW.idPost, 'post');
    
    UPDATE tbReputacao 
    SET pontos = pontos + 5,
        nivel = CASE 
            WHEN pontos + 5 >= 1000 THEN 'Mestre'
            WHEN pontos + 5 >= 500 THEN 'Avançado'
            WHEN pontos + 5 >= 200 THEN 'Intermediário'
            WHEN pontos + 5 >= 50 THEN 'Júnior'
            ELSE 'Iniciante'
        END
    WHERE idUtilizador = NEW.idUtilizador;
END//
DELIMITER ;

-- =====================================================
-- ÍNDICES ADICIONAIS PARA PERFORMANCE
-- =====================================================

-- Índices compostos para consultas frequentes
CREATE INDEX idx_posts_usuario_data ON tbPosts(idUtilizador, data_criacao DESC);
CREATE INDEX idx_perguntas_usuario_status ON tbPerguntas(idUtilizador, status, data_criacao DESC);
CREATE INDEX idx_respostas_pergunta_usuario ON tbRespostas(idPergunta, data_criacao);
CREATE INDEX idx_notificacoes_usuario_lida ON tbNotificacoes(idUtilizador, lida, data_criacao DESC);
CREATE INDEX idx_projetos_estado_data ON tbProjetos(estado, data_criacao DESC);
CREATE INDEX idx_membros_projeto_funcao ON tbMembrosProjeto(idProjeto, funcao, status);

-- =====================================================
-- PROCEDIMENTOS ARMAZENADOS ÚTEIS
-- =====================================================

-- Procedimento para atualizar ranking de usuários
DELIMITER //
CREATE PROCEDURE sp_atualizar_ranking()
BEGIN
    SET @row_number = 0;
    
    UPDATE tbReputacao r
    SET r.posicao_ranking = (@row_number := @row_number + 1)
    ORDER BY r.pontos DESC;
END//
DELIMITER ;

-- Procedimento para limpar notificações antigas
DELIMITER //
CREATE PROCEDURE sp_limpar_notificacoes_antigas(IN dias_limite INT)
BEGIN
    DELETE FROM tbNotificacoes 
    WHERE lida = 1 
    AND data_criacao < DATE_SUB(NOW(), INTERVAL dias_limite DAY);
END//
DELIMITER ;

-- =====================================================
-- FIM DO SCRIPT SQL
-- =====================================================

-- Mostrar mensagem de conclusão
SELECT 'NeuroCampus - Base de dados criada com sucesso!' as mensagem;
