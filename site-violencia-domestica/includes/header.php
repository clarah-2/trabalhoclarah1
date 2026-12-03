<?php
// Carrega configuração e detecta BASE_URL automaticamente
require_once dirname(__DIR__) . '/config/config.php';
$pagina_atual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Site de autoajuda sobre violência doméstica. Informações, recursos e apoio para mulheres em situação de vulnerabilidade.">
  <title><?= isset($titulo_pagina) ? htmlspecialchars($titulo_pagina) . ' | ' : '' ?>Renascer - Violência Doméstica</title>
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>💜</text></svg>">
</head>
<body>

<nav class="navbar">
  <a href="<?= BASE_URL ?>index.php" class="logo">
    <span class="logo-icon">💜</span>
    <span>Renascer</span>
  </a>

  <ul class="nav-links">
    <li><a href="<?= BASE_URL ?>index.php"       class="<?= $pagina_atual === 'index.php'       ? 'ativo' : '' ?>">Início</a></li>
    <li><a href="<?= BASE_URL ?>o-que-e.php"     class="<?= $pagina_atual === 'o-que-e.php'     ? 'ativo' : '' ?>">O Que É</a></li>
    <li><a href="<?= BASE_URL ?>sinais.php"       class="<?= $pagina_atual === 'sinais.php'       ? 'ativo' : '' ?>">Sinais de Alerta</a></li>
    <li><a href="<?= BASE_URL ?>depoimentos.php"  class="<?= $pagina_atual === 'depoimentos.php'  ? 'ativo' : '' ?>">Depoimentos</a></li>
    <li><a href="<?= BASE_URL ?>ajuda.php"        class="btn-ajuda-nav <?= $pagina_atual === 'ajuda.php' ? 'ativo' : '' ?>">🆘 Preciso de Ajuda</a></li>
  </ul>

  <button class="hamburger" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- Alerta de emergência flutuante -->
<div class="alerta-emergencia">
  <button class="alerta-fechar" title="Fechar">✕</button>
  <h4>🆘 Em perigo agora?</h4>
  <p>Ligue gratuitamente a qualquer hora:</p>
  <div class="numero">📞 180</div>
</div>

<!-- Botão sair rápido -->
<button class="btn-sair-rapido" title="Sair rapidamente do site">
  ⚡ Sair agora
</button>
