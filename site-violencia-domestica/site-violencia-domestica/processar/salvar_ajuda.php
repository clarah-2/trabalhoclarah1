<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['erro' => 'Método não permitido.']);
    exit;
}

require_once dirname(__DIR__) . '/config/db.php';

$dados = json_decode(file_get_contents('php://input'), true);
if (!$dados) {
    echo json_encode(['erro' => 'Dados inválidos.']);
    exit;
}

$nome      = trim($dados['nome']       ?? '');
$idade     = intval($dados['idade']    ?? 0);
$endereco  = trim($dados['endereco']   ?? '');
$cidade    = trim($dados['cidade']     ?? '');
$estado    = trim($dados['estado']     ?? '');
$telefone  = trim($dados['telefone']   ?? '');
$email     = trim($dados['email']      ?? '');
$descricao = trim($dados['descricao']  ?? '');
$urgente   = (!empty($dados['urgente']) && $dados['urgente']) ? 1 : 0;

// tipo_violencia pode vir como array ou string
$tipos = $dados['tipo_violencia[]'] ?? $dados['tipo_violencia'] ?? [];
if (!is_array($tipos)) $tipos = [$tipos];
$tipo_violencia = implode(',', array_filter(array_map('trim', $tipos)));

$estados_validos = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS',
                    'MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];

if (!$nome || !$endereco || !$cidade || !$estado) {
    echo json_encode(['erro' => 'Preencha todos os campos obrigatórios.']); exit;
}
if ($idade < 16 || $idade > 100) {
    echo json_encode(['erro' => 'Idade inválida.']); exit;
}
if (!in_array($estado, $estados_validos)) {
    echo json_encode(['erro' => 'Estado inválido.']); exit;
}
if (!$tipo_violencia) {
    echo json_encode(['erro' => 'Selecione pelo menos um tipo de violência.']); exit;
}
if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['erro' => 'E-mail inválido.']); exit;
}

$conn = conectar();
$stmt = $conn->prepare(
    "INSERT INTO pedidos_ajuda
     (nome, idade, endereco, cidade, estado, telefone, email, tipo_violencia, descricao, urgente)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);
// 10 parâmetros: s i s s s s s s s i
$stmt->bind_param('sisssssssi',
    $nome, $idade, $endereco, $cidade, $estado,
    $telefone, $email, $tipo_violencia, $descricao, $urgente
);

if ($stmt->execute()) {
    echo json_encode(['sucesso' => true, 'id' => $conn->insert_id]);
} else {
    echo json_encode(['erro' => 'Erro ao salvar. Verifique a conexão com o banco.']);
}

$stmt->close();
$conn->close();
