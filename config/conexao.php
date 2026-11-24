<?php
session_start();

$host     = '127.0.0.1';
$dbname   = 'studio_tatuagem_db';
$username = 'root';
$password = '';
$charset  = 'utf8mb4';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=$charset",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Erro crítico de conexão: " . $e->getMessage());
}

function setFlash($tipo, $mensagem) {
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
}

// Proteção global de rotas (exceto a própria tela de login)
$paginaAtual = basename($_SERVER['PHP_SELF']);
if ($paginaAtual !== 'login.php' && !isset($_SESSION['usuario_id'])) {
    header('Location: /studio_tatuagem/login.php');
    exit;
}