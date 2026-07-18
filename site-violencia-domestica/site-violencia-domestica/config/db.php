<?php
require_once __DIR__ . '/config.php';

// ─── Banco de dados ──────────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // ← Altere se necessário
define('DB_PASS', '');          // ← Altere se necessário (XAMPP padrão: vazio)
define('DB_NAME', 'violencia_domestica');

function conectar() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die(json_encode(['erro' => 'Erro de conexão: ' . $conn->connect_error]));
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
