<?php
// BASE_URL já foi definida pelo header.php
?>
<footer>
  <div class="footer-grid">
    <div class="footer-sobre">
      <h3>💜 Renascer</h3>
      <p>Um espaço seguro de informação, apoio e autoajuda para mulheres em situação de violência doméstica. Você não está sozinha.</p>
      <br>
      <a href="tel:180" class="numero-emergencia-footer">📞 180 — Central da Mulher</a>
    </div>

    <div class="footer-col">
      <h4>Páginas</h4>
      <ul>
        <li><a href="<?= BASE_URL ?>index.php">Início</a></li>
        <li><a href="<?= BASE_URL ?>o-que-e.php">O Que É Violência Doméstica</a></li>
        <li><a href="<?= BASE_URL ?>sinais.php">Sinais de Alerta</a></li>
        <li><a href="<?= BASE_URL ?>depoimentos.php">Depoimentos</a></li>
        <li><a href="<?= BASE_URL ?>ajuda.php">Buscar Ajuda</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Canais de Apoio</h4>
      <ul>
        <li><a href="tel:180">180 · Central da Mulher</a></li>
        <li><a href="tel:190">190 · Polícia Militar</a></li>
        <li><a href="tel:192">192 · SAMU</a></li>
        <li><a href="tel:100">100 · Direitos Humanos</a></li>
        <li><a href="tel:188">188 · CVV (Suicídio)</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Recursos</h4>
      <ul>
        <li><a href="#">Lei Maria da Penha</a></li>
        <li><a href="#">CRAS · Assistência Social</a></li>
        <li><a href="#">Delegacia da Mulher</a></li>
        <li><a href="#">Casa Abrigo</a></li>
        <li><a href="<?= BASE_URL ?>admin/">Painel Admin</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <span>© 2026 Renascer · Site de Autoajuda — Violência Doméstica</span>
    <span style="opacity:0.6;font-size:0.8rem">Todas as informações são sigilosas e seguras.</span>
  </div>
</footer>

<script src="<?= ASSETS_URL ?>js/main.js"></script>
</body>
</html>
