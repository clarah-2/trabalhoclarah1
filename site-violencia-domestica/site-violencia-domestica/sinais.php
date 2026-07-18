<?php
$titulo_pagina = 'Sinais de Alerta & Quiz';
require_once __DIR__ . '/includes/header.php';
?>

<div style="height:70px"></div>

<section style="background:linear-gradient(135deg,var(--roxo-escuro),var(--roxo-medio));padding:80px 2rem;text-align:center;color:#fff">
  <div class="container">
    <div class="badge" style="background:rgba(255,255,255,0.2);color:#fff">Autoavaliação</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3rem);margin:1rem 0">
      Sinais de alerta &amp; Quiz
    </h1>
    <p style="max-width:600px;margin:0 auto;opacity:.9;font-size:1.05rem">
      Reconhecer os sinais é o primeiro passo. Responda ao quiz confidencial e receba orientações personalizadas.
    </p>
  </div>
</section>

<!-- ══ SINAIS ══ -->
<section class="secao">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Fique atenta</div>
      <h2>Sinais de que algo está errado</h2>
      <p>Muitas vezes a violência começa de forma sutil. Reconheça os padrões.</p>
    </div>

    <div class="tabs-wrapper">
      <div class="tabs">
        <button class="tab-btn ativo" data-tab="tab-s-comportamento">🔴 Comportamento do agressor</button>
        <button class="tab-btn" data-tab="tab-s-vitima">🟡 Como você se sente</button>
        <button class="tab-btn" data-tab="tab-s-inicio">🟠 Sinais iniciais</button>
      </div>

      <div id="tab-s-comportamento" class="tab-content ativo">
        <div class="grid-3">
          <?php foreach ([
            ['😤','Ciúme excessivo',   'Chama de amor, mas controla com quem você fala, aonde vai e o que faz.'],
            ['📵','Isolamento',         'Afasta você de amigos, família e da sua rede de apoio social.'],
            ['📱','Monitoramento',      'Lê suas mensagens, rastreia sua localização, exige reportar onde está.'],
            ['💢','Explosões de raiva', 'Quebra objetos, grita, perde o controle com frequência.'],
            ['😔','Humilhação',         'Te chama de burra, feia, inútil — especialmente na frente de outros.'],
            ['🔄','Ciclo de abuso',     'Agride, pede perdão com presentes e promessas, repete o ciclo.'],
            ['💸','Controle financeiro','Não te deixa ter dinheiro próprio ou saber de contas da família.'],
            ['⚠️','Ameaças',           'Ameaça você, filhos, família, ou de tirar a própria vida se você for embora.'],
            ['🪤','Culpabilização',     '"Você me provocou." "Olha o que você me fez fazer." Nunca é culpa dele.'],
          ] as $s): ?>
            <div class="card animar-entrada">
              <div style="font-size:2rem;margin-bottom:.8rem"><?= $s[0] ?></div>
              <h3><?= $s[1] ?></h3><p><?= $s[2] ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div id="tab-s-vitima" class="tab-content">
        <div class="grid-3">
          <?php foreach ([
            ['😰','Você tem medo',      'Sente medo de expressar opiniões, de discordar ou de não agradar.'],
            ['🪞','Baixa autoestima',   'Acredita que não merece coisa boa, que é culpada pelo que acontece.'],
            ['🚪','Isolamento',         'Perdeu amigos, não visita família, sente que só tem ele na vida.'],
            ['🎭','Andando em ovos',    'Monitora o humor dele constantemente para evitar uma explosão.'],
            ['🤐','Segredos',           'Esconde marcas, inventa desculpas, não conta o que acontece.'],
            ['😞','Vergonha',           'Sente vergonha do que acontece em casa como se fosse culpa sua.'],
            ['💔','Amor por medo',      'Fica no relacionamento por medo das consequências de sair.'],
            ['🌪️','Confusão mental',    'Não sabe mais o que é real — ele faz você duvidar da sua memória.'],
            ['😴','Exaustão',           'Está sempre cansada de tentar "não provocar" e manter a paz.'],
          ] as $s): ?>
            <div class="card animar-entrada">
              <div style="font-size:2rem;margin-bottom:.8rem"><?= $s[0] ?></div>
              <h3><?= $s[1] ?></h3><p><?= $s[2] ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div id="tab-s-inicio" class="tab-content">
        <div style="max-width:700px;margin:0 auto">
          <div style="background:var(--roxo-palido);border-radius:16px;padding:2rem;margin-bottom:2rem">
            <h3 style="color:var(--roxo-escuro);margin-bottom:1rem">⚠️ Sinais precoces — antes da violência física</h3>
            <p style="color:var(--cinza)">A violência raramente começa com agressão física. Ela começa com pequenos comportamentos controladores que parecem normais ou até românticos.</p>
          </div>
          <?php foreach ([
            ['🌹','Pressa no relacionamento','Quer compromisso sério muito rápido, declara amor intenso cedo demais.'],
            ['💬','"Eu só quero te proteger"','Usa cuidado como desculpa para controlar com quem você fala.'],
            ['🎭','Personalidade dupla',      'É encantador com todos, mas crítico e exigente só com você.'],
            ['📲','Precisa saber tudo',       'Liga inúmeras vezes, fica bravo se você não responde imediatamente.'],
            ['😤','Ciúme = amor?',            'Apresenta ciúme doentio como prova de amor. Isso não é amor, é controle.'],
            ['🗣️','Críticas constantes',      'Critica seu jeito de se vestir, seus amigos, suas decisões.'],
          ] as $s): ?>
            <div style="display:flex;gap:1.2rem;align-items:flex-start;margin-bottom:1.5rem">
              <div style="font-size:1.8rem;min-width:40px"><?= $s[0] ?></div>
              <div>
                <strong style="color:var(--roxo-escuro)"><?= $s[1] ?></strong>
                <p style="color:var(--cinza);font-size:.9rem;margin-top:.3rem"><?= $s[2] ?></p>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ QUIZ ══ -->
<section class="secao secao-roxo" id="quiz">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Ferramenta de autoajuda</div>
      <h2>Quiz de Autoavaliação</h2>
      <p>Suas respostas são completamente confidenciais. Responda com honestidade.</p>
    </div>

    <div class="quiz-container">
      <div id="quiz-inicio" style="text-align:center;padding:2rem 0">
        <div style="font-size:4rem;margin-bottom:1.5rem">🧩</div>
        <h3 style="color:var(--roxo-escuro);font-size:1.5rem;margin-bottom:1rem">Quiz de Situação de Risco</h3>
        <p style="color:var(--cinza);margin-bottom:2rem;max-width:500px;margin-left:auto;margin-right:auto">
          Este quiz tem 10 perguntas sobre seu relacionamento. Leva cerca de 3 minutos.
          Não há respostas certas ou erradas — apenas seja honesta consigo mesma.
        </p>
        <div style="background:var(--roxo-palido);border-radius:12px;padding:1rem;margin-bottom:2rem;font-size:.9rem;color:var(--cinza)">
          🔒 Seus dados não são armazenados de forma identificável. Apenas a pontuação geral é registrada para fins estatísticos.
        </div>
        <button class="btn btn-roxo btn-lg" onclick="
          document.getElementById('quiz-inicio').style.display='none';
          document.getElementById('quiz-perguntas').style.display='block';
          QuizManager.iniciar();
        ">💜 Começar o Quiz</button>
      </div>

      <div id="quiz-perguntas" style="display:none">
        <div class="quiz-progress">
          <div class="progress-bar"><div class="progress-fill" style="width:0%"></div></div>
          <div class="quiz-num">1 de 10</div>
        </div>
        <div class="quiz-pergunta">Carregando pergunta...</div>
        <div class="quiz-opcoes"></div>
      </div>

      <div id="resultado-quiz" class="resultado-quiz"></div>
    </div>
  </div>
</section>

<!-- ══ CICLO DA VIOLÊNCIA ══ -->
<section class="secao">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Entenda</div>
      <h2>O Ciclo da Violência</h2>
      <p>Entender o ciclo ajuda a sair dele.</p>
    </div>
    <div style="max-width:800px;margin:0 auto">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
        <?php foreach ([
          ['🌩️','Fase da tensão',   '#e74c3c','O agressor fica irritado, reclama de tudo. A vítima "anda em ovos" para não provocar. A tensão cresce.'],
          ['💥','Fase da explosão', '#c0392b','A violência acontece — física, psicológica, sexual. É o momento mais perigoso e traumatizante.'],
          ['🌹','Lua de mel',       '#8e44ad','Ele pede perdão, faz promessas, traz presentes. Jura que vai mudar. A vítima acredita e fica.'],
          ['😌','Fase calma',       '#6a1e9a','Período de paz relativa. Parece que mudou de verdade. Mas a tensão começa a acumular novamente...'],
        ] as $i => $c): ?>
          <div class="card animar-entrada" style="border-top:4px solid <?= $c[2] ?>">
            <div style="font-size:2rem;margin-bottom:.8rem"><?= $c[0] ?></div>
            <h3 style="color:var(--roxo-escuro)"><?= ($i+1).'. '.$c[1] ?></h3>
            <p style="color:var(--cinza);font-size:.9rem"><?= $c[3] ?></p>
          </div>
        <?php endforeach; ?>
      </div>
      <div style="background:var(--roxo-palido);border-radius:16px;padding:2rem;margin-top:2rem;text-align:center">
        <strong style="color:var(--roxo-escuro);font-size:1.1rem">💡 O ciclo só para quando ele termina.</strong>
        <p style="color:var(--cinza);margin-top:.8rem">
          Muitas mulheres ficam no relacionamento porque acreditam que a fase da lua de mel é a verdade.
          Mas estatisticamente, cada ciclo fica mais violento que o anterior. Sair com segurança é possível.
        </p>
        <a href="<?= BASE_URL ?>ajuda.php" class="btn btn-roxo" style="margin-top:1.5rem">Ver como sair com segurança →</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
