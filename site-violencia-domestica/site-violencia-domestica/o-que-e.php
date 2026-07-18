<?php
$titulo_pagina = 'O Que É Violência Doméstica';
require_once __DIR__ . '/includes/header.php';
?>

<div style="height:70px"></div>

<section style="background:linear-gradient(135deg,var(--roxo-escuro),var(--roxo-medio));padding:80px 2rem;text-align:center;color:#fff">
  <div class="container">
    <div class="badge" style="background:rgba(255,255,255,0.2);color:#fff">Educação &amp; Informação</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3rem);margin:1rem 0">
      O que é violência doméstica?
    </h1>
    <p style="max-width:600px;margin:0 auto;opacity:.9;font-size:1.05rem">
      Entender é o primeiro passo. A violência tem muitas faces — nem sempre é visível, mas sempre é real.
    </p>
  </div>
</section>

<!-- ══ DEFINIÇÃO ══ -->
<section class="secao">
  <div class="container">
    <div class="grid-2" style="align-items:center;gap:4rem">
      <div>
        <div class="badge">Definição</div>
        <h2 style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--roxo-escuro);margin:.8rem 0 1rem">
          Violência doméstica é qualquer ato que cause sofrimento
        </h2>
        <p style="color:var(--cinza);margin-bottom:1rem">
          Segundo a <strong>Lei Maria da Penha (Lei nº 11.340/2006)</strong>, violência doméstica é qualquer ação ou omissão
          baseada no gênero que cause morte, lesão, sofrimento físico, sexual ou psicológico e dano moral ou patrimonial.
        </p>
        <p style="color:var(--cinza);margin-bottom:1rem">
          Ela ocorre no âmbito da unidade doméstica, da família, ou em qualquer relação íntima de afeto —
          independentemente de coabitação. Pode ser praticada por companheiro, ex-companheiro, familiar
          ou qualquer pessoa com quem a vítima conviva ou já tenha convivido.
        </p>
        <div style="background:var(--roxo-palido);border-left:4px solid var(--roxo-medio);padding:1.2rem 1.5rem;border-radius:0 12px 12px 0;margin-top:1.5rem">
          <strong style="color:var(--roxo-escuro)">💡 Importante:</strong>
          <span style="color:var(--cinza)"> Violência doméstica NÃO É assunto de família. É crime. E toda mulher tem o direito de denunciar e ser protegida.</span>
        </div>
      </div>
      <div>
        <div class="card" style="background:var(--roxo-palido);border:none">
          <h3 style="color:var(--roxo-escuro);margin-bottom:1.5rem">📜 Lei Maria da Penha</h3>
          <?php foreach ([
            'Reconhece 5 formas de violência doméstica',
            'Prevê medidas protetivas de urgência em 48h',
            'Cria juizados especializados de violência doméstica',
            'Garante atendimento policial especializado',
            'Prevê assistência jurídica, psicológica e social gratuita',
            'Permite prisão em flagrante do agressor',
          ] as $p): ?>
            <div style="display:flex;gap:.8rem;margin-bottom:1rem;align-items:flex-start">
              <span style="color:var(--roxo-medio);font-size:1.2rem;min-width:24px">✓</span>
              <span style="color:var(--cinza);font-size:.95rem"><?= $p ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ══ TIPOS COM TABS ══ -->
<section class="secao secao-cinza">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Tipos</div>
      <h2>As 5 formas reconhecidas pela lei</h2>
      <p>Clique em cada tipo para entender com detalhes.</p>
    </div>

    <div class="tabs-wrapper">
      <div class="tabs">
        <button class="tab-btn ativo" data-tab="tab-fisica">🤜 Física</button>
        <button class="tab-btn" data-tab="tab-psicologica">🧠 Psicológica</button>
        <button class="tab-btn" data-tab="tab-sexual">⚠️ Sexual</button>
        <button class="tab-btn" data-tab="tab-patrimonial">💸 Patrimonial</button>
        <button class="tab-btn" data-tab="tab-moral">🔇 Moral</button>
      </div>

      <?php
      $tabs = [
        ['fisica', '🤜', 'Violência Física',
          'Qualquer conduta que ofenda a integridade ou saúde corporal da vítima, mesmo que não deixe marcas visíveis.',
          ['Tapas, socos, empurrões','Chutes, mordidas, arranhões','Jogar objetos contra a vítima','Queimaduras, asfixia','Puxões de cabelo','Uso de arma ou instrumento'],
          'var(--perigo)', '🚨', 'O que fazer imediatamente',
          '1. Vá a um local seguro<br>2. Ligue 190 (Polícia) ou 192 (SAMU)<br>3. Documente as lesões<br>4. Registre boletim de ocorrência<br>5. Solicite medida protetiva'],
        ['psicologica', '🧠', 'Violência Psicológica',
          'Conduta que cause dano emocional, diminuição da autoestima, perturbação do desenvolvimento ou que vise degradar ou controlar.',
          ['Xingamentos e humilhações','Ameaças a filhos, família ou animais','Isolamento social forçado','Controle do que veste, come, faz','Gaslighting (manipulação da realidade)','Vigilância constante'],
          'var(--alerta)', '💡', 'Como reconhecer',
          'Você sente que <em>está ficando louca</em>? Questiona sua própria memória? Sente que não pode tomar decisões sozinha? Esses são sinais clássicos de violência psicológica.'],
        ['sexual', '⚠️', 'Violência Sexual',
          'Qualquer conduta que a constranja a presenciar, manter ou participar de relação sexual não desejada, mediante intimidação, ameaça, coação ou uso da força.',
          ['Estupro dentro do casamento (é crime!)','Forçar atos sexuais que causam desgosto','Impedir uso de contraceptivos','Forçar gravidez ou aborto','Prostituição forçada'],
          '#8e44ad', '🛡️', 'Seus direitos',
          'Você tem direito à contracepção de emergência, interrupção legal da gravidez em caso de estupro, e atendimento médico gratuito no SUS em até 72h.'],
        ['patrimonial', '💸', 'Violência Patrimonial',
          'Conduta que configure retenção, subtração ou destruição de objetos, documentos pessoais, bens, valores ou instrumentos de trabalho.',
          ['Esconder ou destruir documentos','Controlar ou confiscar salário','Impedir de trabalhar','Destruir roupas, objetos ou eletrônicos','Tirar o nome de contas bancárias'],
          'var(--sucesso)', '📋', 'Como se proteger',
          'Guarde cópias dos seus documentos em local seguro. Tenha uma conta bancária própria. O CRAS oferece auxílio financeiro e orientação jurídica gratuita.'],
        ['moral', '🔇', 'Violência Moral',
          'Conduta que configure calúnia, difamação ou injúria, atingindo a honra e reputação da mulher perante a sociedade e familiares.',
          ['Espalhar rumores falsos','Humilhar na frente de família e amigos','Difamação nas redes sociais','Revelar informações íntimas','Xingamentos em público'],
          'var(--roxo-claro)', '⚖️', 'Punição legal',
          'Calúnia, difamação e injúria são crimes. Registre um BO e guarde provas (prints, testemunhos). A pena pode chegar a 3 anos de prisão.'],
      ];
      foreach ($tabs as $i => $t): ?>
        <div id="tab-<?= $t[0] ?>" class="tab-content <?= $i === 0 ? 'ativo' : '' ?>">
          <div class="grid-2" style="align-items:start">
            <div>
              <h3 style="color:var(--roxo-escuro);margin-bottom:1rem"><?= $t[1] . ' ' . $t[2] ?></h3>
              <p style="color:var(--cinza);margin-bottom:1rem"><?= $t[3] ?></p>
              <h4 style="color:var(--roxo-escuro);margin-bottom:.8rem">Exemplos:</h4>
              <ul style="color:var(--cinza);padding-left:1.2rem">
                <?php foreach ($t[4] as $ex): ?><li style="margin-bottom:.4rem"><?= $ex ?></li><?php endforeach; ?>
              </ul>
            </div>
            <div class="card" style="border-top:4px solid <?= $t[5] ?>">
              <div style="font-size:2rem;margin-bottom:1rem"><?= $t[6] ?></div>
              <h4 style="color:var(--roxo-escuro);margin-bottom:.8rem"><?= $t[7] ?></h4>
              <p style="color:var(--cinza);font-size:.9rem"><?= $t[8] ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ FAQ ══ -->
<section class="secao">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Dúvidas frequentes</div>
      <h2>Perguntas que muitas mulheres têm</h2>
    </div>
    <div style="max-width:800px;margin:0 auto">
      <?php
      $faqs = [
        ['Se ele nunca me bateu, é violência?', 'Sim! Violência doméstica vai muito além da agressão física. Humilhações, ameaças, controle financeiro, isolamento social e violência sexual também são formas reconhecidas pela Lei Maria da Penha.'],
        ['Posso denunciar se não tenho provas físicas?', 'Sim. Você pode registrar um Boletim de Ocorrência mesmo sem marcas visíveis. Seu relato tem valor legal. Datas, locais, testemunhas, mensagens e áudios são provas importantes.'],
        ['Vou perder meus filhos se denunciar?', 'Não. A Lei Maria da Penha protege a guarda dos filhos. A medida protetiva pode inclusive proibir o agressor de se aproximar das crianças. Você não perde a guarda por denunciar.'],
        ['E se eu depender financeiramente dele?', 'O CRAS (Centro de Referência de Assistência Social) oferece suporte social e financeiro. Casas-abrigo fornecem moradia, alimentação e apoio. Há rede de apoio para isso.'],
        ['O que é medida protetiva de urgência?', 'É uma ordem judicial que proíbe o agressor de se aproximar de você, seus filhos e sua família. É solicitada na delegacia e deve ser concedida em até 48h. Descumprir é crime.'],
        ['Posso retirar a denúncia?', 'Pela Lei Maria da Penha (crimes com lesão corporal), o processo continua mesmo se você quiser retirar. Isso é uma proteção para você — para evitar que o agressor te pressione a desistir.'],
      ];
      foreach ($faqs as $i => $faq): ?>
        <div class="accordion-item animar-entrada">
          <button class="accordion-btn <?= $i === 0 ? 'ativo' : '' ?>">
            <?= $faq[0] ?><span class="seta">▼</span>
          </button>
          <div class="accordion-conteudo" <?= $i === 0 ? 'style="max-height:500px"' : '' ?>>
            <div class="accordion-conteudo-inner"><?= $faq[1] ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ CTA ══ -->
<section class="secao secao-escuro" style="text-align:center">
  <div class="container">
    <h2 style="font-family:'Playfair Display',serif;font-size:2rem;margin-bottom:1rem">Agora que você sabe, qual é o próximo passo?</h2>
    <p style="opacity:.85;margin-bottom:2rem;max-width:500px;margin-left:auto;margin-right:auto">
      Faça o quiz de autoavaliação, busque ajuda ou compartilhe sua história para ajudar outras mulheres.
    </p>
    <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
      <a href="<?= BASE_URL ?>sinais.php"      class="btn btn-primario btn-lg">📋 Fazer o quiz</a>
      <a href="<?= BASE_URL ?>ajuda.php"       class="btn btn-perigo btn-lg">🆘 Buscar ajuda</a>
      <a href="<?= BASE_URL ?>depoimentos.php" class="btn btn-secundario btn-lg">💬 Ver depoimentos</a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
