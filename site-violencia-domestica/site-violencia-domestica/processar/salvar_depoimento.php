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

$nome     = trim($dados['nome']        ?? '');
$idade    = intval($dados['idade']      ?? 0);
$cidade   = trim($dados['cidade']       ?? '');
$estado   = trim($dados['estado']       ?? '');
$situacao = trim($dados['situacao']     ?? '');
$dep      = trim($dados['depoimento']   ?? '');
$aceita   = isset($dados['aceita_compartilhar']) && $dados['aceita_compartilhar'] ? 1 : 0;

$estados_validos   = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS',
                       'MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
$situacoes_validas = ['em_risco','saiu','recuperando','outro'];

if (!$nome || !$cidade || !$estado || !$situacao || !$dep) {
    echo json_encode(['erro' => 'Preencha todos os campos obrigatórios.']); exit;
}
if ($idade < 16 || $idade > 100) {
    echo json_encode(['erro' => 'Idade inválida.']); exit;
}
if (!in_array($estado, $estados_validos)) {
    echo json_encode(['erro' => 'Estado inválido.']); exit;
}
if (!in_array($situacao, $situacoes_validas)) {
    echo json_encode(['erro' => 'Situação inválida.']); exit;
}
if (mb_strlen($dep) < 20) {
    echo json_encode(['erro' => 'O depoimento deve ter pelo menos 20 caracteres.']); exit;
}

$conn = conectar();
$stmt = $conn->prepare(
    "INSERT INTO depoimentos (nome, idade, cidade, estado, depoimento, situacao, aceita_compartilhar)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
// 7 parâmetros: s i s s s s i
$stmt->bind_param('sissssi', $nome, $idade, $cidade, $estado, $dep, $situacao, $aceita);

if ($stmt->execute()) {
    echo json_encode(['sucesso' => true, 'id' => $conn->insert_id]);
} else {
    echo json_encode(['erro' => 'Erro ao salvar. Tente novamente.']);
}

$stmt->close();
$conn->close();
