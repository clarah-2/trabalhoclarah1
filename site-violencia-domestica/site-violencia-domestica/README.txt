=====================================================
  RENASCER - SITE SOBRE VIOLÊNCIA DOMÉSTICA
  Guia de Instalação e Configuração
=====================================================

REQUISITOS:
-----------
- PHP 7.4 ou superior
- MySQL 5.7 ou superior (ou MariaDB 10.3+)
- Servidor web: Apache ou Nginx (ou XAMPP / WAMP local)

PASSO A PASSO:
--------------

1. COPIAR OS ARQUIVOS
   Copie a pasta inteira para o diretório raiz do seu servidor:
   - XAMPP:  C:\xampp\htdocs\renascer\
   - WAMP:   C:\wamp64\www\renascer\
   - Linux:  /var/www/html/renascer/

2. CRIAR O BANCO DE DADOS
   a) Abra o phpMyAdmin (geralmente http://localhost/phpmyadmin)
   b) Clique em "SQL" ou "Importar"
   c) Execute o conteúdo do arquivo: config/banco.sql
   OU cole e execute diretamente na aba SQL.

3. CONFIGURAR A CONEXÃO
   Abra o arquivo: config/db.php
   Altere as linhas:
     define('DB_USER', 'root');   → seu usuário MySQL
     define('DB_PASS', '');       → sua senha MySQL
   
   O nome do banco (DB_NAME) já está configurado como: violencia_domestica

4. ACESSAR O SITE
   Abra o navegador e acesse:
   http://localhost/renascer/
   
   Painel administrativo:
   http://localhost/renascer/admin/
   Senha padrão: renascer2024
   (ALTERE a senha no arquivo admin/index.php, linha: define('ADMIN_SENHA', '...'))

ESTRUTURA DE ARQUIVOS:
----------------------
renascer/
├── index.php          → Página inicial
├── o-que-e.php        → O que é violência doméstica
├── sinais.php         → Sinais de alerta + Quiz
├── depoimentos.php    → Depoimentos e formulário
├── ajuda.php          → Buscar ajuda + formulário
├── includes/
│   ├── header.php     → Cabeçalho e navbar
│   └── footer.php     → Rodapé
├── config/
│   ├── db.php         → Configuração do banco de dados
│   └── banco.sql      → Script para criar o banco
├── processar/
│   ├── salvar_depoimento.php  → Salva depoimentos
│   ├── salvar_ajuda.php       → Salva pedidos de ajuda
│   └── salvar_quiz.php        → Salva resultados do quiz
├── admin/
│   └── index.php      → Painel administrativo
└── assets/
    ├── css/style.css  → Estilos (roxo/branco)
    └── js/main.js     → Interações JavaScript

CANAIS DE EMERGÊNCIA (já incluídos no site):
--------------------------------------------
📞 180 · Central de Atendimento à Mulher (gratuito, 24h)
📞 190 · Polícia Militar
📞 192 · SAMU
📞 100 · Direitos Humanos (denúncia anônima)
📞 188 · CVV (apoio emocional)

=====================================================
