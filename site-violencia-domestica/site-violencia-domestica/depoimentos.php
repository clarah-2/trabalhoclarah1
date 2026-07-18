<?php
$titulo_pagina = 'Depoimentos';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';

// Buscar depoimentos aprovados
$conn        = conectar();
$stmt        = $conn->prepare("SELECT nome, idade, cidade, estado, depoimento, situacao, data_cadastro FROM depoimentos WHERE aprovado=1 AND aceita_compartilhar=1 ORDER BY data_cadastro DESC LIMIT 20");
$stmt->execute();
$resultado   = $stmt->get_result();
$depoimentos = $resultado->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$situacao_label = [
  'em_risco'    => ['😰','Em situação de risco','#e74c3c'],
  'saiu'        => ['🚶','Saiu da situação',    '#27ae60'],
  'recuperando' => ['🌱','Se recuperando',      '#f39c12'],
  'outro'       => ['💜','Compartilhando',       '#9b59b6'],
];

$estados = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS',
            'MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
?>

<div style="height:70px"></div>

<section style="background:linear-gradient(135deg,var(--roxo-escuro),var(--roxo-medio));padding:80px 2rem;text-align:center;color:#fff">
  <div class="container">
    <div class="badge" style="background:rgba(255,255,255,0.2);color:#fff">Histórias reais</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3rem);margin:1rem 0">
      Depoimentos &amp; Histórias
    </h1>
    <p style="max-width:600px;margin:0 auto;opacity:.9;font-size:1.05rem">
      Cada história aqui representa coragem. Leia, se inspire e, quando estiver pronta, compartilhe a sua.
    </p>
  </div>
</section>

<!-- ══ DEPOIMENTOS ══ -->
<section class="secao">
  <div class="container">
    <?php if (count($depoimentos) > 0): ?>
      <div class="secao-titulo">
        <div class="badge">Da comunidade</div>
        <h2>Histórias compartilhadas</h2>
        <p><?= count($depoimentos) ?> depoimento<?= count($depoimentos) !== 1 ? 's' : '' ?> aprovado<?= count($depoimentos) !== 1 ? 's' : '' ?></p>
      </div>
      <div class="grid-3">
        <?php foreach ($depoimentos as $d):
          $sit = $situacao_label[$d['situacao']] ?? ['💜','','#9b59b6'];
        ?>
          <div class="depoimento-card animar-entrada">
            <div class="aspas">"</div>
            <p><?= nl2br(htmlspecialchars(mb_substr($d['depoimento'], 0, 280))) ?><?= mb_strlen($d['depoimento']) > 280 ? '...' : '' ?></p>
            <div class="depoimento-autor">
              <?= htmlspecialchars($d['nome']) ?>, <?= (int)$d['idade'] ?> anos
              · <?= htmlspecialchars($d['cidade']) ?>/<?= htmlspecialchars($d['estado']) ?>
            </div>
            <div class="depoimento-tag" style="background:<?= $sit[2] ?>22;color:<?= $sit[2] ?>">
              <?= $sit[0] ?> <?= $sit[1] ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    <?php else: ?>
      <!-- Exemplos enquanto o banco está vazio -->
      <div class="secao-titulo">
        <div class="badge">Inspiração</div>
        <h2>Histórias que dão força</h2>
        <p>Seja a primeira a compartilhar e inspirar outras mulheres.</p>
      </div>
      <div class="grid-3">
        <?php foreach ([
          ['Ana Paula',  34,'São Paulo',      'SP','Passei 8 anos achando que era culpa minha. Quando liguei pro 180, a atendente me disse "você não merece isso" e algo em mim mudou naquele dia. Hoje tenho minha própria vida e meus filhos estão bem.','saiu'],
          ['Mariana',    41,'Rio de Janeiro',  'RJ','Fui para a casa-abrigo com meus dois filhos sem nada. Hoje tenho emprego, minha própria casa e meus filhos são felizes. A rede de apoio foi fundamental. Existe vida depois — uma vida muito melhor.','recuperando'],
          ['Conceição',  29,'Belo Horizonte',  'MG','A medida protetiva foi o primeiro respiro que tive em anos. O juiz ouviu minha história e em 48h eu estava protegida pela lei. Não desistam — o sistema pode funcionar para vocês também.','saiu'],
          ['Fernanda',   37,'Curitiba',        'PR','Achei que ninguém ia acreditar em mim porque a violência era só psicológica. Mas a delegacia da mulher acolheu tudo que eu tinha para contar. Não precisei de marcas para ser levada a sério.','recuperando'],
          ['Rosimeire',  45,'Salvador',        'BA','Fui ao CRAS sem esperança. Saí de lá com um plano completo — moradia temporária, apoio psicológico e orientação jurídica. Existem pessoas do seu lado que você ainda não conheceu.','saiu'],
          ['Juliana',    26,'Fortaleza',       'CE','Tinha medo de ligar pro 180 porque achava que iam me julgar. A atendente foi incrível, sem nenhum julgamento. Me explicou meus direitos com paciência. Foi meu primeiro passo.','recuperando'],
        ] as $d):
          $sit = $situacao_label[$d[5]];
        ?>
          <div class="depoimento-card animar-entrada">
            <div class="aspas">"</div>
            <p><?= htmlspecialchars($d[4]) ?></p>
            <div class="depoimento-autor"><?= htmlspecialchars($d[0]) ?>, <?= $d[1] ?> anos · <?= $d[2] ?>/<?= $d[3] ?></div>
            <div class="depoimento-tag" style="background:<?= $sit[2] ?>22;color:<?= $sit[2] ?>"><?= $sit[0] ?> <?= $sit[1] ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- ══ FORMULÁRIO ══ -->
<section class="secao secao-roxo" id="enviar">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Sua vez</div>
      <h2>Compartilhe sua história</h2>
      <p>Seu depoimento pode ser o incentivo que outra mulher precisa para dar o primeiro passo.</p>
    </div>

    <div style="max-width:750px;margin:0 auto">

      <div id="sucesso-depoimento" style="display:none;text-align:center;padding:3rem;background:var(--branco);border-radius:20px;box-shadow:0 8px 40px var(--sombra-forte);margin-bottom:2rem">
        <div style="font-size:4rem;margin-bottom:1rem">💜</div>
        <h3 style="color:var(--roxo-escuro);margin-bottom:1rem">Obrigada pela sua coragem!</h3>
        <p style="color:var(--cinza)">Seu depoimento foi enviado e será revisado em breve. Assim que aprovado, aparecerá aqui para inspirar outras mulheres.</p>
      </div>

      <form id="form-depoimento" style="background:var(--branco);border-radius:20px;padding:2.5rem;box-shadow:0 8px 40px var(--sombra-forte)">

        <div style="background:var(--roxo-palido);border-radius:12px;padding:1rem 1.5rem;margin-bottom:2rem;font-size:.9rem;color:var(--cinza)">
          🔒 <strong>Privacidade:</strong> Seus dados são tratados com sigilo total. Você escolhe o que pode ser publicado.
        </div>

        <div class="form-row">
          <div class="form-grupo">
            <label>Nome (ou apelido) *</label>
            <input type="text" name="nome" placeholder="Como deseja ser chamada" required maxlength="150">
          </div>
          <div class="form-grupo">
            <label>Idade *</label>
            <input type="number" name="idade" placeholder="Sua idade" required min="16" max="100">
          </div>
        </div>

        <div class="form-row">
          <div class="form-grupo">
            <label>Cidade *</label>
            <input type="text" name="cidade" placeholder="Sua cidade" required maxlength="100">
          </div>
          <div class="form-grupo">
            <label>Estado *</label>
            <select name="estado" required>
              <option value="">Selecione...</option>
              <?php foreach ($estados as $e): ?>
                <option value="<?= $e ?>"><?= $e ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form-grupo">
          <label>Sua situação atual *</label>
          <select name="situacao" required>
            <option value="">Selecione o que melhor descreve...</option>
            <option value="em_risco">Ainda estou em situação de risco</option>
            <option value="saiu">Já saí da situação de violência</option>
            <option value="recuperando">Estou em processo de recuperação</option>
            <option value="outro">Prefiro não informar / Outro</option>
          </select>
        </div>

        <div class="form-grupo">
          <label>Seu depoimento *</label>
          <textarea name="depoimento" placeholder="Conte sua história. Escreva o que sentir vontade de compartilhar." required minlength="20"></textarea>
        </div>

        <div class="form-grupo">
          <label class="form-check">
            <input type="checkbox" name="aceita_compartilhar" value="1">
            <span class="form-check-label">Autorizo a publicação do meu depoimento no site (dados identificadores podem ser omitidos se preferir).</span>
          </label>
        </div>

        <button type="submit" class="btn btn-roxo btn-lg" style="width:100%">
          💜 Enviar meu depoimento
        </button>
      </form>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
