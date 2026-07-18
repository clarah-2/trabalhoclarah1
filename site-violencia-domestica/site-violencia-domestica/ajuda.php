<?php
$titulo_pagina = 'Buscar Ajuda';
require_once __DIR__ . '/includes/header.php';

$estados = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS',
            'MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
?>

<div style="height:70px"></div>

<section style="background:linear-gradient(135deg,#c0392b,#e74c3c);padding:80px 2rem;text-align:center;color:#fff">
  <div class="container">
    <div class="badge" style="background:rgba(255,255,255,0.2);color:#fff">Você não está sozinha</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:clamp(2rem,4vw,3rem);margin:1rem 0">
      Buscar ajuda é um ato de coragem
    </h1>
    <p style="max-width:600px;margin:0 auto 2rem;opacity:.95;font-size:1.05rem">
      Aqui você encontra todos os canais de apoio, orientações práticas e o formulário para pedir ajuda diretamente.
    </p>
    <div style="display:inline-flex;gap:.5rem;align-items:center;background:rgba(255,255,255,.15);padding:1rem 2rem;border-radius:50px;font-size:1.8rem;font-weight:800">
      📞 180 — Ligue agora, é gratuito
    </div>
  </div>
</section>

<!-- ══ EMERGÊNCIA ══ -->
<section id="emergencia" style="background:#c0392b;padding:2rem">
  <div class="container">
    <h2 style="color:#fff;text-align:center;margin-bottom:1.5rem;font-size:1.5rem">🆘 Está em perigo AGORA?</h2>
    <div class="grid-4">
      <?php foreach ([
        ['180','Central da Mulher',  'Gratuito · 24h · Sigilo'],
        ['190','Polícia Militar',    'Emergência · Vá agora'],
        ['192','SAMU',               'Se estiver ferida'],
        ['100','Direitos Humanos',   'Denúncia anônima'],
      ] as $e): ?>
        <a href="tel:<?= $e[0] ?>" style="background:rgba(255,255,255,.15);border:2px solid rgba(255,255,255,.4);border-radius:16px;padding:1.5rem;text-align:center;text-decoration:none;color:#fff;display:block;transition:all .3s" onmouseover="this.style.background='rgba(255,255,255,.25)'" onmouseout="this.style.background='rgba(255,255,255,.15)'">
          <div style="font-size:1.8rem;font-weight:800;margin-bottom:.3rem">📞 <?= $e[0] ?></div>
          <div style="font-weight:600;margin-bottom:.2rem"><?= $e[1] ?></div>
          <div style="font-size:.8rem;opacity:.8"><?= $e[2] ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ REDE DE APOIO ══ -->
<section class="secao">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Recursos</div>
      <h2>Rede de apoio completa</h2>
      <p>Conheça todos os serviços disponíveis gratuitamente para você.</p>
    </div>
    <div class="grid-2">
      <?php foreach ([
        ['📞','180 — Central de Atendimento à Mulher','Atendimento gratuito, sigiloso e 24h. Orienta, registra denúncias e encaminha para serviços especializados.','tel:180','180'],
        ['🏛️','Delegacia Especializada da Mulher (DEAM)','Registre Boletim de Ocorrência e solicite Medida Protetiva de Urgência. Busque a delegacia mais próxima.','#',''],
        ['🏠','Casa Abrigo','Moradia segura e sigilosa para mulheres em risco com filhos menores. Acesso via DEAM ou serviço social.','#',''],
        ['👩‍⚖️','Juizado de Violência Doméstica','Atua com medidas protetivas e processos criminais. Mais ágil que varas comuns.','#',''],
        ['🤝','CRAS / CREAS','Assistência social, orientação e acesso a benefícios. Presente em todos os municípios.','#',''],
        ['💊','SUS — Saúde da Mulher','Atendimento médico, psicológico e contracepção de emergência pós-violência sexual.','#',''],
        ['📱','App Clique 180','Aplicativo oficial do Governo Federal com mapa de serviços e chat de atendimento.','#',''],
        ['💬','CVV — 188','Centro de Valorização da Vida. Apoio emocional gratuito 24h. Para momentos de crise e desespero.','tel:188','188'],
      ] as $r): ?>
        <a href="<?= $r[3] ?>" class="recurso-card animar-entrada">
          <div class="recurso-icone"><?= $r[0] ?></div>
          <div class="recurso-info">
            <h4><?= $r[1] ?></h4>
            <p><?= $r[2] ?></p>
          </div>
          <?php if ($r[4]): ?>
            <div class="recurso-numero"><?= $r[4] ?></div>
          <?php endif; ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ PLANO DE SEGURANÇA ══ -->
<section class="secao secao-roxo">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Guia prático</div>
      <h2>Plano de saída segura</h2>
      <p>Se você está pensando em deixar a situação de violência, planejamento salva vidas.</p>
    </div>
    <div style="max-width:800px;margin:0 auto">
      <div class="timeline">
        <?php foreach ([
          ['📋','Organize seus documentos',    'Guarde em local seguro: RG, CPF, certidão de nascimento, passaporte, documentos dos filhos, comprovante de residência, cartão de saúde.'],
          ['💰','Reserve dinheiro aos poucos', 'Se puder, guarde pequenas quantias em local que ele não acesse. Contas na casa de familiares ou amigos são opções.'],
          ['🏃','Identifique para onde ir',    'Casa de familiar, amigo de confiança ou Casa Abrigo. Ligue para o 180 para descobrir opções na sua cidade.'],
          ['📱','Tenha contatos de emergência','Grave os números 180, 190 e de pessoas de confiança. Se possível em papel escondido.'],
          ['👶','Inclua as crianças no plano', 'Pense com antecedência sobre escola, saúde e guarda temporária. A Delegacia orienta sobre medida protetiva para os filhos.'],
          ['🗣️','Avise alguém de confiança',  'Diga a uma pessoa de confiança qual é o seu plano. Combinem um código de emergência caso precise de ajuda.'],
          ['📸','Documente a violência',       'Fotografe lesões, guarde capturas de tela de mensagens ameaçadoras, anote datas e locais. Isso fortalece sua proteção legal.'],
          ['🚗','Planeje a hora de ir',        'O momento mais seguro costuma ser quando o agressor está fora ou dormindo. Não anuncie que vai embora.'],
        ] as $i => $p): ?>
          <div class="timeline-item animar-entrada">
            <div class="timeline-icone"><?= $p[0] ?></div>
            <div class="timeline-conteudo">
              <h3><?= ($i+1).'. '.$p[1] ?></h3>
              <p><?= $p[2] ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ══ FORMULÁRIO DE PEDIDO DE AJUDA ══ -->
<section class="secao" style="background:var(--roxo-palido)">
  <div class="container">
    <div class="secao-titulo">
      <div class="badge">Contato sigiloso</div>
      <h2>Preencha para receber orientação</h2>
      <p>Suas informações são tratadas com total sigilo e usadas para orientar você ao melhor recurso disponível.</p>
    </div>

    <div style="max-width:700px;margin:0 auto">
      <form id="form-ajuda" style="background:var(--branco);border-radius:20px;padding:2.5rem;box-shadow:0 8px 40px var(--sombra-forte)">

        <div style="background:#fdecea;border-radius:12px;padding:1rem 1.5rem;margin-bottom:2rem;font-size:.9rem;color:#c0392b;border-left:4px solid #c0392b">
          🆘 <strong>Se estiver em perigo imediato, ligue 190 (Polícia) AGORA.</strong> Este formulário é para orientação — não substitui o atendimento de emergência.
        </div>

        <div class="form-row">
          <div class="form-grupo">
            <label>Seu nome *</label>
            <input type="text" name="nome" placeholder="Nome ou apelido" required maxlength="150">
          </div>
          <div class="form-grupo">
            <label>Idade *</label>
            <input type="number" name="idade" placeholder="Sua idade" required min="16" max="100">
          </div>
        </div>

        <div class="form-grupo">
          <label>Endereço / Referência *</label>
          <input type="text" name="endereco" placeholder="Bairro, rua ou ponto de referência próximo" required>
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

        <div class="form-row">
          <div class="form-grupo">
            <label>Telefone (opcional)</label>
            <input type="tel" name="telefone" placeholder="(00) 00000-0000">
          </div>
          <div class="form-grupo">
            <label>E-mail (opcional)</label>
            <input type="email" name="email" placeholder="seu@email.com">
          </div>
        </div>

        <div class="form-grupo">
          <label>Tipo de violência sofrida *</label>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem;margin-top:.5rem">
            <?php foreach (['fisica'=>'🤜 Física','psicologica'=>'🧠 Psicológica','sexual'=>'⚠️ Sexual','financeira'=>'💸 Financeira','moral'=>'🔇 Moral'] as $val => $label): ?>
              <label style="display:flex;gap:.5rem;align-items:center;cursor:pointer;padding:.7rem 1rem;border:2px solid #e0d0f0;border-radius:10px;font-size:.9rem;transition:all .2s">
                <input type="checkbox" name="tipo_violencia[]" value="<?= $val ?>" style="accent-color:var(--roxo-medio)">
                <?= $label ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="form-grupo">
          <label>Descreva brevemente a situação</label>
          <textarea name="descricao" placeholder="O que está acontecendo? Há quanto tempo? Tem filhos envolvidos? Qualquer detalhe que possa ajudar..."></textarea>
        </div>

        <div class="form-grupo">
          <label class="form-check">
            <input type="checkbox" name="urgente" value="1">
            <span class="form-check-label" style="color:var(--perigo);font-weight:600">⚡ Esta situação é urgente — estou em perigo imediato</span>
          </label>
        </div>

        <button type="submit" class="btn btn-roxo btn-lg" style="width:100%">
          💜 Quero ajuda
        </button>
        <p style="text-align:center;margin-top:1rem;font-size:.8rem;color:var(--cinza)">
          Todas as informações são sigilosas e protegidas. Nenhum dado será compartilhado sem sua autorização.
        </p>
      </form>
    </div>
  </div>
</section>

<!-- Modal sucesso -->
<div class="modal-overlay" id="modal-sucesso-ajuda">
  <div class="modal" style="text-align:center">
    <div style="font-size:4rem;margin-bottom:1rem">💜</div>
    <h3 style="color:var(--roxo-escuro);margin-bottom:1rem">Pedido recebido!</h3>
    <p style="color:var(--cinza);margin-bottom:1.5rem">
      Suas informações foram registradas com segurança. Enquanto isso, lembre-se que você pode ligar agora:
    </p>
    <a href="tel:180" class="btn btn-perigo btn-lg" style="margin-bottom:1rem;display:block">📞 180 — Central da Mulher</a>
    <button class="btn btn-roxo" onclick="fecharModal('modal-sucesso-ajuda')">Fechar</button>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
