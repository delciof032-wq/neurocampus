# 🧠 NeuroCampus - Rede Social Acadêmica

Uma plataforma colaborativa para estudantes, professores e pesquisadores compartilharem conhecimento, colaborarem em projetos e construírem o futuro juntos.

## 📋 Sobre o Projeto

O NeuroCampus é uma rede social acadêmica desenvolvida em PHP com arquitetura modular, focada em conectar a comunidade acadêmica através de:

- **Feed de Notícias**: Compartilhamento de conhecimento e experiências
- **Fórum de Perguntas**: Sistema de Q&A com reputação
- **Projetos Colaborativos**: Espaço para trabalho em equipe
- **Sistema de Notificações**: Mantendo todos conectados
- **Perfil Acadêmico**: Destaque de skills e conquistas

## 🏗️ Arquitetura

### Estrutura de Diretórios

```
/neurocampus
│
├── config/                 # Configurações do sistema
│   └── database.php       # Conexão e funções do banco
│
├── modules/               # Módulos PHP funcionais
│   ├── auth/             # Autenticação e sessões
│   ├── users/            # Gestão de usuários e perfil
│   ├── posts/            # Feed e publicações
│   ├── questions/        # Fórum de perguntas
│   ├── projects/         # Projetos colaborativos
│   └── notifications/    # Sistema de notificações
│
├── shared/               # Componentes compartilhados
│   ├── header.php        # Cabeçalho do site
│   ├── footer.php        # Rodapé do site
│   ├── sidebar.php       # Menu de navegação
│   └── functions.php     # Funções utilitárias
│
├── public/               # Páginas acessíveis
│   ├── index.php         # Feed principal
│   ├── login.php         # Página de login
│   ├── register.php      # Página de registro
│   ├── profile.php       # Perfil do usuário
│   ├── questions.php     # Lista de perguntas
│   ├── projects.php      # Lista de projetos
│   └── notifications.php # Central de notificações
│
├── assets/               # Recursos estáticos
│   ├── css/              # Estilos CSS
│   │   ├── style.css     # Estilos principais
│   │   └── auth.css      # Estilos de autenticação
│   ├── js/               # JavaScript
│   │   └── main.js       # Scripts principais
│   └── images/           # Imagens do sistema
│
└── README.md             # Este arquivo
```

## 🚀 Instalação

### Pré-requisitos

- PHP 7.4+ ou 8.0+
- MySQL 5.7+ ou MariaDB 10.3+
- Servidor web (Apache/Nginx)
- Extensões PHP: PDO, MySQLi, GD, cURL

### Passos para Instalação

1. **Clonar o repositório**
   ```bash
   git clone <repositório-url>
   cd neurocampus
   ```

2. **Configurar o Banco de Dados**
   ```sql
   CREATE DATABASE bdNeurocampus;
   USE bdNeurocampus;
   CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   
   -- Importar o arquivo SQL com as tabelas
   SOURCE neurocampus.sql;
   ```

3. **Configurar Conexão**
   - Editar `config/database.php`
   - Ajustar credenciais do banco de dados

4. **Configurar Permissões**
   ```bash
   chmod 755 assets/images/
   chmod 755 assets/images/posts/
   chmod 755 assets/images/profiles/
   ```

5. **Configurar Servidor Web**
   - Document root apontando para `public/`
   - Habilitar mod_rewrite (Apache)
   - Configurar URL amigáveis

## 🗄️ Estrutura do Banco de Dados

### Tabelas Principais

- **tbUtilizadores**: Informações dos usuários
- **tbPosts**: Publicações do feed
- **tbPerguntas**: Perguntas do fórum
- **tbProjetos**: Projetos colaborativos
- **tbNotificacoes**: Sistema de notificações
- **tbReputacao**: Sistema de pontos e níveis

### Relacionamentos

- Usuários → Posts (1:N)
- Usuários → Perguntas (1:N)
- Usuários → Projetos (N:M)
- Usuários → Skills (N:M)
- Perguntas → Respostas (1:N)

## 🔧 Funcionalidades

### Autenticação
- ✅ Login e registro seguros
- ✅ Hash de senhas com password_hash()
- ✅ Sessões seguras
- ✅ Proteção CSRF

### Feed Social
- ✅ Criação de posts com texto e imagens
- ✅ Sistema de curtidas
- ✅ Comentários em tempo real
- ✅ Upload de imagens

### Fórum de Perguntas
- ✅ Criação de perguntas e respostas
- ✅ Sistema de melhor resposta
- ✅ Busca e filtragem
- ✅ Pontos de reputação

### Projetos Colaborativos
- ✅ Criação e gestão de projetos
- � Sistema de membros e funções
- ✅ Estados do projeto (aberto, em andamento, concluído)
- ✅ Busca de projetos

### Sistema de Notificações
- ✅ Notificações em tempo real
- ✅ Marcar como lido/não lido
- ✅ Categorias de notificações
- ✅ Contador de não lidas

## 🎨 Interface Responsiva

- **Mobile-first**: Design adaptativo para todos os dispositivos
- **Bootstrap 5**: Framework CSS moderno
- **Componentes modulares**: Header, sidebar, footer compartilhados
- **Animações suaves**: Transições e micro-interações

## 🔐 Segurança

### Implementado
- ✅ Prevenção de SQL Injection (PDO com prepared statements)
- ✅ Prevenção de XSS (htmlspecialchars)
- ✅ Proteção CSRF com tokens
- ✅ Validação de uploads de arquivos
- ✅ Senhas seguras com hash
- ✅ Proteção de páginas privadas

### Recomendações
- 🔒 Implementar HTTPS
- 🔒 Configurar CORS
- 🔒 Rate limiting em APIs
- 🔒 Validação adicional no backend

## 📱 Tecnologias Utilizadas

### Backend
- **PHP 8.0+**: Linguagem principal
- **MySQL/MariaDB**: Banco de dados
- **PDO**: Abstração de banco de dados

### Frontend
- **HTML5**: Estrutura semântica
- **CSS3**: Estilos e animações
- **JavaScript ES6+**: Interatividade
- **Bootstrap 5**: Framework CSS

### Ferramentas
- **Composer**: Gerenciador de dependências (opcional)
- **Git**: Controle de versão

## 🚀 Deploy

### Produção
1. Configurar ambiente de produção
2. Ajustar variáveis de ambiente
3. Habilitar cache
4. Configurar CDN para assets
5. Monitorar performance

### Desenvolvimento
```bash
# Iniciar servidor de desenvolvimento
php -S localhost:8000 -t public/
```

## 🤝 Contribuição

### Como Contribuir
1. Fork do projeto
2. Criar branch para feature
3. Commit das mudanças
4. Push para o branch
5. Abrir Pull Request

### Padrões de Código
- PSR-4 para autoloading
- PSR-12 para estilo de código
- Comentários PHPDoc
- Nomenclatura em português

## 📝 Licença

Este projeto está licenciado sob a MIT License.

## 📞 Contato

- **Desenvolvedor**: [Seu Nome]
- **Email**: [seu@email.com]
- **GitHub**: [seu-github]

## 🗺️ Roadmap

### Versão 1.0 (Atual)
- ✅ Sistema básico de rede social
- ✅ Autenticação e perfis
- ✅ Feed e notificações
- ✅ Fórum de perguntas
- ✅ Projetos colaborativos

### Versão 1.1 (Planejado)
- 🔄 Chat em tempo real
- 🔄 Sistema de mensagens privadas
- 🔄 Integração com calendário acadêmico
- 🔄 Sistema de eventos

### Versão 2.0 (Futuro)
- 🔮 Aplicativo mobile
- 🔮 Integração com LMS
- 🔮 Sistema de gamificação avançado
- 🔮 IA para recomendações

---

**Desenvolvido com ❤️ para a comunidade acadêmica**
