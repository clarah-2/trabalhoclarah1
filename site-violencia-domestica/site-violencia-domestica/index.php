<?php
$titulo_pagina = 'Início';
require_once __DIR__ . '/includes/header.php';
?>

<!-- ══ HERO ══ -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-text">
      <h1>Você <span>não está</span><br>sozinha</h1>
      <p>
        Violência doméstica é crime. Existe saída, existe ajuda, existe um novo começo.
        Aqui você encontra informação, acolhimento e caminhos para reconstruir sua vida com segurança.
      </p>
      <div class="hero-btns">
        <a href="<?= BASE_URL ?>ajuda.php"  class="btn btn-primario btn-lg">🆘 Preciso de ajuda agora</a>
        <a href="<?= BASE_URL ?>sinais.php" class="btn btn-secundario btn-lg">📋 Fazer o quiz</a>
      </div>
    </div>

    <div class="hero-card">
      <h3>📊 Realidade que não pode ser ignorada</h3>
      <div class="stat-grid">
        <div class="stat-item">
          <span class="stat-num" data-alvo="1" data-sufixo=" a cada 7min">0</span>
          <span class="stat-label">mulher agredida</span>
        </div>
        <div class="stat-item">
          <span class="stat-num" data-alvo="52" data-sufixo="%">0</span>
          <span class="stat-label">não denunciam por medo</span>
        </div>
        <div class="stat-item">
          <span class="stat-num" data-alvo="180" data-sufixo="⚡">0</span>
          <span class="stat-label">disque-denúncia gratuito</span>
        </div>
        <div class="stat-item">
          <span class="stat-num" data-alvo="4" data-sufixo="x">0</span>
          <span class="stat-label">mais risco em casa</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ FAIXA EMERGÊNCIA ══ -->
<section style="background:#e74c3c;padding:1.5rem 2rem;text-align:center">
  <p style="color:#fff;font-size:1.1rem;font-weight:600;margin:0">
    🆘 Em situação de perigo? Ligue agora:
    <a href="tel:180" style="color:#fff;font-size:1.4rem;font-weight:800;margin:0 .8rem">180</a>
    (Central da Mulher · Gratuito · 24h)
    <a href="tel:190" style="color:#fff;font-size:1.1rem;font-weight:700;margin:0 .8rem">ou 190</a>
    (Polícia)
  </p>
</section>

<!-- ══ O QUE OFERECEMOS ══ -->
<section class="secao">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Como podemos ajudar</div>
      <h2>Um espaço criado para você</h2>
      <p>Informação, acolhimento e ferramentas práticas para cada passo da sua jornada.</p>
    </div>

    <div class="grid-3">
      <div class="card animar-entrada">
        <div class="card-icone">📚</div>
        <h3>Informação clara</h3>
        <p>Entenda os tipos de violência doméstica, seus direitos pela Lei Maria da Penha e os recursos disponíveis no Brasil.</p>
        <br>
        <a href="<?= BASE_URL ?>o-que-e.php" class="btn btn-roxo btn-sm">Saiba mais →</a>
      </div>
      <div class="card animar-entrada">
        <div class="card-icone">🧩</div>
        <h3>Quiz de autoavaliação</h3>
        <p>Responda perguntas confidenciais para entender melhor sua situação e receber orientações personalizadas.</p>
        <br>
        <a href="<?= BASE_URL ?>sinais.php" class="btn btn-roxo btn-sm">Fazer o quiz →</a>
      </div>
      <div class="card animar-entrada">
        <div class="card-icone">💜</div>
        <h3>Histórias reais</h3>
        <p>Leia depoimentos de mulheres que encontraram coragem, compartilhe a sua história e inspire outras.</p>
        <br>
        <a href="<?= BASE_URL ?>depoimentos.php" class="btn btn-roxo btn-sm">Ver depoimentos →</a>
      </div>
      <div class="card animar-entrada">
        <div class="card-icone">🗺️</div>
        <h3>Rede de apoio</h3>
        <p>Conheça todos os canais de atendimento: delegacias, CRAS, casas-abrigo e linhas de apoio.</p>
        <br>
        <a href="<?= BASE_URL ?>ajuda.php" class="btn btn-roxo btn-sm">Ver recursos →</a>
      </div>
      <div class="card animar-entrada">
        <div class="card-icone">🔒</div>
        <h3>Sigilo total</h3>
        <p>Nenhuma informação sua é compartilhada sem seu consentimento. Seu anonimato é nossa prioridade.</p>
        <br>
        <a href="<?= BASE_URL ?>depoimentos.php#enviar" class="btn btn-roxo btn-sm">Compartilhar →</a>
      </div>
      <div class="card animar-entrada">
        <div class="card-icone">⚡</div>
        <h3>Ajuda de emergência</h3>
        <p>Se estiver em perigo imediato, temos um guia rápido de como agir, ligar e sair de casa com segurança.</p>
        <br>
        <a href="<?= BASE_URL ?>ajuda.php#emergencia" class="btn btn-perigo btn-sm">Ver guia urgente →</a>
      </div>
    </div>
  </div>
</section>

<!-- ══ TIPOS DE VIOLÊNCIA ══ -->
<section class="secao secao-roxo">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Conheça</div>
      <h2>Tipos de violência doméstica</h2>
      <p>A violência não é só física. Reconheça todas as formas.</p>
    </div>
    <div class="grid-4">
      <?php
      $tipos = [
        ['🤜','Física',       'Agressões, empurrões, tapas, socos. Qualquer contato físico que cause dor ou lesão.'],
        ['🧠','Psicológica',  'Humilhações, ameaças, isolamento, controle, manipulação emocional.'],
        ['💸','Financeira',   'Controle do dinheiro, impedir de trabalhar, destruir bens, dependência forçada.'],
        ['🔇','Moral',        'Difamação, calúnia, humilhação pública, descrédito perante família e amigos.'],
        ['⚠️','Sexual',       'Forçar relações sexuais, atos não consentidos mesmo dentro do casamento.'],
        ['📵','Digital',      'Monitoramento de celular, vazamento de fotos, cyberstalking, controle online.'],
        ['👶','Contra filhos','Usar crianças como instrumento de manipulação, ameaças envolvendo os filhos.'],
        ['🏠','Patrimonial',  'Destruir documentos, roupas, objetos pessoais, impedir acesso à moradia.'],
      ];
      foreach ($tipos as $t): ?>
        <div class="card animar-entrada" style="text-align:center">
          <div style="font-size:2.5rem;margin-bottom:.8rem"><?= $t[0] ?></div>
          <h3><?= $t[1] ?></h3>
          <p><?= $t[2] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:3rem">
      <a href="<?= BASE_URL ?>o-que-e.php" class="btn btn-roxo btn-lg">Aprender mais sobre cada tipo →</a>
    </div>
  </div>
</section>

<!-- ══ LINHA DO TEMPO ══ -->
<section class="secao">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Autoajuda</div>
      <h2>O caminho para uma vida segura</h2>
      <p>Cada passo importa. Você pode recomeçar.</p>
    </div>
    <div class="timeline">
      <?php
      $passos = [
        ['🔍','Reconheça a situação',    'O primeiro passo é perceber que o que acontece com você não é normal nem é culpa sua. Violência é crime.'],
        ['💬','Quebre o silêncio',        'Fale com alguém de confiança — amiga, familiar, vizinha. Ou ligue anonimamente para o 180.'],
        ['📋','Documente as evidências', 'Fotografe lesões, guarde mensagens de ameaça, anote datas e testemunhas. Isso fortalece sua proteção legal.'],
        ['🏃','Monte um plano de saída', 'Tenha documentos acessíveis, uma bolsa preparada, local seguro identificado e contatos de emergência.'],
        ['🛡️','Busque proteção legal',   'Registre boletim de ocorrência, solicite medida protetiva e acione a Delegacia da Mulher.'],
        ['🌱','Reconstrua sua vida',      'Com apoio psicológico, assistência social e rede de suporte, um novo capítulo começa.'],
      ];
      foreach ($passos as $i => $p): ?>
        <div class="timeline-item animar-entrada">
          <div class="timeline-icone"><?= $p[0] ?></div>
          <div class="timeline-conteudo">
            <h3>Passo <?= $i+1 ?>: <?= $p[1] ?></h3>
            <p><?= $p[2] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ DEPOIMENTOS DESTAQUE ══ -->
<section class="secao secao-escuro">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Inspiração</div>
      <h2>Histórias que dão força</h2>
      <p>Mulheres reais que encontraram coragem para recomeçar.</p>
    </div>
    <div class="grid-3">
      <div class="depoimento-card animar-entrada">
        <div class="aspas">"</div>
        <p>Passei 8 anos achando que era culpa minha. Quando liguei pro 180, a atendente me disse "você não merece isso" e algo em mim mudou naquele dia.</p>
        <div class="depoimento-autor">Ana Paula, 34 anos · São Paulo</div>
        <div class="depoimento-tag">💪 Sobrevivente</div>
      </div>
      <div class="depoimento-card animar-entrada">
        <div class="aspas">"</div>
        <p>Fui para a casa-abrigo com meus dois filhos sem nada. Hoje tenho emprego, minha própria casa e meus filhos são felizes. Existe vida depois.</p>
        <div class="depoimento-autor">Mariana, 41 anos · Rio de Janeiro</div>
        <div class="depoimento-tag">🌱 Reconstruindo</div>
      </div>
      <div class="depoimento-card animar-entrada">
        <div class="aspas">"</div>
        <p>A medida protetiva foi o primeiro respiro que tive em anos. O juiz ouviu minha história e em 48h eu estava protegida pela lei.</p>
        <div class="depoimento-autor">Conceição, 29 anos · Minas Gerais</div>
        <div class="depoimento-tag">🛡️ Protegida</div>
      </div>
    </div>
    <div style="text-align:center;margin-top:3rem">
      <a href="<?= BASE_URL ?>depoimentos.php" class="btn btn-primario btn-lg">Ver todos os depoimentos</a>
    </div>
  </div>
</section>

<!-- ══ CTA FINAL ══ -->
<section class="secao" style="background:var(--roxo-palido);text-align:center">
  <div class="container">
    <div style="max-width:600px;margin:0 auto">
      <div style="font-size:3rem;margin-bottom:1rem">💜</div>
      <h2 style="font-family:'Playfair Display',serif;font-size:2.2rem;color:var(--roxo-escuro);margin-bottom:1rem">
        Pronto para dar o próximo passo?
      </h2>
      <p style="color:var(--cinza);margin-bottom:2rem;font-size:1.05rem">
        Nenhum passo precisa ser perfeito — apenas honesto. Estamos aqui para você, no seu tempo.
      </p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
        <a href="<?= BASE_URL ?>sinais.php" class="btn btn-roxo btn-lg">📋 Fazer o quiz de autoavaliação</a>
        <a href="<?= BASE_URL ?>ajuda.php"  class="btn btn-perigo btn-lg">🆘 Preciso de ajuda agora</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
