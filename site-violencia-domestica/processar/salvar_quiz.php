<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['erro' => 'Método não permitido.']);
    exit;
}

require_once dirname(__DIR__) . '/config/db.php';

$dados     = json_decode(file_get_contents('php://input'), true);
$pontuacao = intval($dados['pontuacao'] ?? 0);
$nivel     = strip_tags(trim($dados['nivel'] ?? ''));

if ($pontuacao < 0 || !$nivel) {
    echo json_encode(['erro' => 'Dados inválidos.']);
    exit;
}

$conn = conectar();
$stmt = $conn->prepare("INSERT INTO respostas_quiz (pontuacao, nivel_risco) VALUES (?, ?)");
$stmt->bind_param('is', $pontuacao, $nivel);

if ($stmt->execute()) {
    echo json_encode(['sucesso' => true]);
} else {
    echo json_encode(['erro' => 'Erro ao salvar.']);
}

$stmt->close();
$conn->close();
