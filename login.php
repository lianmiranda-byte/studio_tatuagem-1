<?php
require_once 'config/conexao.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

// Garante que exista pelo menos 1 usuário admin (admin@studio.com / 123456)
$qtdUsers = $pdo->query("SELECT COUNT(*) FROM usuario")->fetchColumn();
if ($qtdUsers == 0) {
    $hash = password_hash('123456', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO usuario (nome, email, senha, nivel) VALUES ('Admin Estúdio', 'admin@studio.com', ?, 'Admin')")->execute([$hash]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT * FROM usuario WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha'])) {
        $_SESSION['usuario_id']    = $user['id_usuario'];
        $_SESSION['usuario_nome']  = $user['nome'];
        $_SESSION['usuario_nivel'] = $user['nivel'];
        header('Location: index.php');
        exit;
    } else {
        $erro = "E-mail ou senha inválidos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Login - Studio Tattoo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/studio_tatuagem/assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page d-flex align-items-center justify-content-center vh-100">
    <div class="card login-card p-4" style="width: 100%; max-width: 400px;">
        <div class="text-center mb-4">
            <i class="bi bi-droplet-half text-danger fs-1"></i>
            <h4 class="mt-2 fw-bold">STUDIO TATTOO</h4>
            <small class="text-secondary">Acesso Restrito ao Sistema</small>
        </div>

        <?php if (isset($erro)): ?>
            <div class="alert alert-danger py-2"><?= $erro ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control" value="admin@studio.com" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Senha</label>
                <input type="password" name="senha" class="form-control" placeholder="••••••" required>
            </div>
            <button type="submit" class="btn btn-danger w-100 fw-bold">Entrar no Sistema</button>
        </form>
        <div class="text-center mt-3">
            <small class="text-secondary">Padrão: admin@studio.com / 123456</small>
        </div>
    </div>
</body>
</html>