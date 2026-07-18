<?php
session_start();

// ─── Senha de acesso ao painel — ALTERE ESTA LINHA ─────────────────────────
define('ADMIN_SENHA', 'renascer2024');

if (isset($_POST['senha']) && $_POST['senha'] === ADMIN_SENHA) {
    $_SESSION['admin'] = true;
}
if (isset($_POST['sair'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

require_once dirname(__DIR__) . '/config/db.php';
// BASE_URL e ASSETS_URL já definidas via config.php (carregado por db.php)

$logado = $_SESSION['admin'] ?? false;

if ($logado) {
    $acao = $_GET['acao'] ?? '';
    $id   = intval($_GET['id'] ?? 0);

    $conn = conectar();

    if ($acao === 'aprovar'       && $id) $conn->query("UPDATE depoimentos SET aprovado=1 WHERE id=$id");
    if ($acao === 'reprovar'      && $id) $conn->query("UPDATE depoimentos SET aprovado=0 WHERE id=$id");
    if ($acao === 'excluir_dep'   && $id) $conn->query("DELETE FROM depoimentos WHERE id=$id");
    if ($acao === 'atender'       && $id) $conn->query("UPDATE pedidos_ajuda SET atendido=1 WHERE id=$id");
    if ($acao === 'excluir_ajuda' && $id) $conn->query("DELETE FROM pedidos_ajuda WHERE id=$id");

    $depoimentos = $conn->query("SELECT * FROM depoimentos ORDER BY aprovado ASC, data_cadastro DESC")->fetch_all(MYSQLI_ASSOC);
    $pedidos     = $conn->query("SELECT * FROM pedidos_ajuda ORDER BY urgente DESC, atendido ASC, data_cadastro DESC")->fetch_all(MYSQLI_ASSOC);
    $stats_quiz  = $conn->query("SELECT nivel_risco, COUNT(*) as total FROM respostas_quiz GROUP BY nivel_risco ORDER BY total DESC")->fetch_all(MYSQLI_ASSOC);

    $total_dep      = count($depoimentos);
    $pendentes_dep  = count(array_filter($depoimentos, fn($d) => !$d['aprovado']));
    $total_ajuda    = count($pedidos);
    $urgentes_ajuda = count(array_filter($pedidos, fn($p) => $p['urgente'] && !$p['atendido']));

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel Admin · Renascer</title>
  <link rel="stylesheet" href="<?= ASSETS_URL ?>css/style.css">
  <style>
    body { background: #f5f0ff; }
    .admin-nav { background: var(--roxo-escuro); padding: 1rem 2rem; display:flex; align-items:center; justify-content:space-between; }
    .admin-nav h1 { color:#fff; font-size:1.2rem; }
    .admin-wrap { max-width:1100px; margin:2rem auto; padding:0 1rem; }
    .stats { display:grid; grid-template-columns:repeat(4,1fr); gap:1.5rem; margin-bottom:2rem; }
    .stat-card { background:#fff; border-radius:16px; padding:1.5rem; box-shadow:0 4px 20px var(--sombra); text-align:center; }
    .stat-card .num { font-size:2.5rem; font-weight:800; color:var(--roxo-medio); }
    .stat-card .lab { font-size:0.85rem; color:var(--cinza); }
    .urgente-badge { background:#e74c3c; color:#fff; padding:.2rem .6rem; border-radius:20px; font-size:.75rem; font-weight:700; }
    .aprovado-badge { background:#27ae60; color:#fff; padding:.2rem .6rem; border-radius:20px; font-size:.75rem; font-weight:700; }
    .pendente-badge { background:#f39c12; color:#fff; padding:.2rem .6rem; border-radius:20px; font-size:.75rem; font-weight:700; }
    table { width:100%; border-collapse:collapse; background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 4px 20px var(--sombra); }
    th { background:var(--roxo-suave); color:var(--roxo-escuro); padding:1rem; text-align:left; font-size:.85rem; }
    td { padding:.9rem 1rem; border-bottom:1px solid #f0e8ff; font-size:.85rem; color:var(--cinza); vertical-align:top; }
    tr:last-child td { border-bottom:none; }
    tr:hover td { background:var(--roxo-palido); }
    .btn-mini { padding:.3rem .8rem; font-size:.8rem; border-radius:20px; text-decoration:none; border:none; cursor:pointer; font-family:inherit; display:inline-block; }
    .btn-verde { background:#27ae60; color:#fff; }
    .btn-verm  { background:#e74c3c; color:#fff; }
    .btn-cin   { background:#95a5a6; color:#fff; }
    .tabs-admin { display:flex; gap:1rem; margin-bottom:1.5rem; flex-wrap:wrap; }
    .tab-admin-btn { padding:.7rem 1.5rem; border:2px solid var(--roxo-claro); background:#fff; border-radius:50px; cursor:pointer; font-family:inherit; font-weight:600; color:var(--roxo-escuro); transition:all .2s; }
    .tab-admin-btn.ativo { background:var(--roxo-medio); color:#fff; border-color:var(--roxo-medio); }
    .login-box { max-width:400px; margin:10vh auto; background:#fff; border-radius:20px; padding:3rem; box-shadow:0 8px 40px var(--sombra-forte); text-align:center; }
    .dep-texto { max-width:280px; max-height:72px; overflow:hidden; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; }
  </style>
</head>
<body>

<?php if (!$logado): ?>
<!-- ── LOGIN ── -->
<div class="login-box">
  <div style="font-size:3rem;margin-bottom:1rem">🔒</div>
  <h2 style="color:var(--roxo-escuro);margin-bottom:.5rem">Painel Admin</h2>
  <p style="color:var(--cinza);margin-bottom:2rem;font-size:.9rem">Acesso restrito · Renascer</p>
  <form method="post">
    <div class="form-grupo" style="text-align:left">
      <label>Senha de acesso</label>
      <input type="password" name="senha" placeholder="••••••••" required autofocus>
    </div>
    <button type="submit" class="btn btn-roxo" style="width:100%;margin-top:.5rem">Entrar</button>
  </form>
  <?php if ($_POST && !$logado): ?>
    <p style="color:var(--perigo);margin-top:1rem;font-size:.9rem">❌ Senha incorreta.</p>
  <?php endif; ?>
</div>

<?php else: ?>
<!-- ── PAINEL ── -->
<div class="admin-nav">
  <h1>💜 Renascer · Painel Admin</h1>
  <div style="display:flex;gap:1rem;align-items:center">
    <a href="<?= BASE_URL ?>index.php" style="color:rgba(255,255,255,.7);font-size:.85rem;text-decoration:none">← Ver site</a>
    <form method="post" style="margin:0">
      <button type="submit" name="sair" value="1" class="btn btn-sm" style="background:rgba(255,255,255,.2);color:#fff;border:1px solid rgba(255,255,255,.4)">Sair</button>
    </form>
  </div>
</div>

<div class="admin-wrap">

  <!-- Estatísticas -->
  <div class="stats">
    <div class="stat-card">
      <div class="num"><?= $total_dep ?></div>
      <div class="lab">Total de Depoimentos</div>
    </div>
    <div class="stat-card">
      <div class="num" style="color:var(--alerta)"><?= $pendentes_dep ?></div>
      <div class="lab">Aguardando Aprovação</div>
    </div>
    <div class="stat-card">
      <div class="num"><?= $total_ajuda ?></div>
      <div class="lab">Pedidos de Ajuda</div>
    </div>
    <div class="stat-card">
      <div class="num" style="color:var(--perigo)"><?= $urgentes_ajuda ?></div>
      <div class="lab">Urgentes Não Atendidos</div>
    </div>
  </div>

  <!-- Tabs -->
  <div class="tabs-admin">
    <button class="tab-admin-btn ativo" onclick="mostrarTab('dep',this)">📝 Depoimentos (<?= $total_dep ?>)</button>
    <button class="tab-admin-btn"       onclick="mostrarTab('aju',this)">🆘 Pedidos de Ajuda (<?= $total_ajuda ?>)</button>
    <button class="tab-admin-btn"       onclick="mostrarTab('quiz',this)">📊 Dados do Quiz</button>
  </div>

  <!-- ── Depoimentos ── -->
  <div id="tab-dep">
    <?php if (!$depoimentos): ?>
      <p style="text-align:center;padding:3rem;color:var(--cinza)">Nenhum depoimento ainda.</p>
    <?php else: ?>
    <table>
      <thead>
        <tr><th>ID</th><th>Nome</th><th>Cidade/UF</th><th>Idade</th><th>Situação</th><th>Depoimento</th><th>Publicar?</th><th>Status</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php foreach ($depoimentos as $d): ?>
        <tr>
          <td><?= $d['id'] ?></td>
          <td><?= htmlspecialchars($d['nome']) ?></td>
          <td><?= htmlspecialchars($d['cidade']) ?>/<?= htmlspecialchars($d['estado']) ?></td>
          <td><?= $d['idade'] ?></td>
          <td><?= htmlspecialchars($d['situacao']) ?></td>
          <td><div class="dep-texto"><?= htmlspecialchars($d['depoimento']) ?></div></td>
          <td><?= $d['aceita_compartilhar'] ? '✅ Sim' : '❌ Não' ?></td>
          <td>
            <?= $d['aprovado']
              ? '<span class="aprovado-badge">Aprovado</span>'
              : '<span class="pendente-badge">Pendente</span>' ?>
          </td>
          <td style="white-space:nowrap">
            <?php if (!$d['aprovado']): ?>
              <a href="?acao=aprovar&id=<?= $d['id'] ?>" class="btn-mini btn-verde">✓ Aprovar</a>
            <?php else: ?>
              <a href="?acao=reprovar&id=<?= $d['id'] ?>" class="btn-mini btn-cin">Desaprovar</a>
            <?php endif; ?>
            &nbsp;
            <a href="?acao=excluir_dep&id=<?= $d['id'] ?>" class="btn-mini btn-verm"
               onclick="return confirm('Excluir este depoimento?')">🗑️</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

  <!-- ── Pedidos de Ajuda ── -->
  <div id="tab-aju" style="display:none">
    <?php if (!$pedidos): ?>
      <p style="text-align:center;padding:3rem;color:var(--cinza)">Nenhum pedido de ajuda ainda.</p>
    <?php else: ?>
    <table>
      <thead>
        <tr><th>ID</th><th>Nome / Idade</th><th>Cidade/UF</th><th>Contato</th><th>Tipo</th><th>Urgente</th><th>Status</th><th>Data</th><th>Ações</th></tr>
      </thead>
      <tbody>
        <?php foreach ($pedidos as $p): ?>
        <tr style="<?= ($p['urgente'] && !$p['atendido']) ? 'background:#fff5f5' : '' ?>">
          <td><?= $p['id'] ?></td>
          <td><?= htmlspecialchars($p['nome']) ?>, <?= $p['idade'] ?>a</td>
          <td><?= htmlspecialchars($p['cidade']) ?>/<?= htmlspecialchars($p['estado']) ?><br>
              <small style="opacity:.7"><?= htmlspecialchars($p['endereco']) ?></small></td>
          <td>
            <?= $p['telefone'] ? htmlspecialchars($p['telefone']).'<br>' : '' ?>
            <?= $p['email']    ? '<small>'.htmlspecialchars($p['email']).'</small>' : '' ?>
          </td>
          <td><?= htmlspecialchars($p['tipo_violencia']) ?></td>
          <td><?= $p['urgente'] ? '<span class="urgente-badge">🆘 URGENTE</span>' : 'Não' ?></td>
          <td>
            <?= $p['atendido']
              ? '<span class="aprovado-badge">Atendido</span>'
              : '<span class="pendente-badge">Pendente</span>' ?>
          </td>
          <td><?= date('d/m/Y H:i', strtotime($p['data_cadastro'])) ?></td>
          <td style="white-space:nowrap">
            <?php if (!$p['atendido']): ?>
              <a href="?acao=atender&id=<?= $p['id'] ?>" class="btn-mini btn-verde">✓ Atendido</a>&nbsp;
            <?php endif; ?>
            <a href="?acao=excluir_ajuda&id=<?= $p['id'] ?>" class="btn-mini btn-verm"
               onclick="return confirm('Excluir este pedido?')">🗑️</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

  <!-- ── Quiz ── -->
  <div id="tab-quiz" style="display:none">
    <div style="background:#fff;border-radius:16px;padding:2rem;box-shadow:0 4px 20px var(--sombra)">
      <h3 style="color:var(--roxo-escuro);margin-bottom:1.5rem">📊 Distribuição de Níveis de Risco</h3>
      <?php if (!$stats_quiz): ?>
        <p style="color:var(--cinza)">Nenhum quiz respondido ainda.</p>
      <?php else:
        $total_quiz = array_sum(array_column($stats_quiz, 'total'));
        foreach ($stats_quiz as $s):
          $pct = $total_quiz > 0 ? round(($s['total'] / $total_quiz) * 100) : 0;
      ?>
        <div style="margin-bottom:1.2rem">
          <div style="display:flex;justify-content:space-between;margin-bottom:.3rem">
            <span style="font-weight:600;color:var(--roxo-escuro)"><?= htmlspecialchars($s['nivel_risco']) ?></span>
            <span style="color:var(--cinza)"><?= $s['total'] ?> (<?= $pct ?>%)</span>
          </div>
          <div style="height:20px;background:#e0d0f0;border-radius:10px;overflow:hidden">
            <div style="height:100%;width:<?= $pct ?>%;background:linear-gradient(90deg,var(--roxo-claro),var(--roxo-medio));border-radius:10px"></div>
          </div>
        </div>
      <?php endforeach;
        echo "<p style='color:var(--cinza);margin-top:1.5rem;font-size:.9rem'>Total: $total_quiz quizzes respondidos</p>";
      endif; ?>
    </div>
  </div>

</div><!-- /admin-wrap -->

<script>
function mostrarTab(id, btn) {
  document.querySelectorAll('[id^="tab-"]').forEach(t => t.style.display = 'none');
  document.getElementById('tab-' + id).style.display = 'block';
  document.querySelectorAll('.tab-admin-btn').forEach(b => b.classList.remove('ativo'));
  btn.classList.add('ativo');
}
</script>

<?php endif; ?>
</body>
</html>
