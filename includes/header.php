<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studio Tattoo - Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Seu CSS Customizado -->
    <link href="/studio_tatuagem/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-secondary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold text-uppercase" href="/studio_tatuagem/index.php">
            <i class="bi bi-droplet-half text-danger"></i> Studio Tattoo
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuNav">
            <ul class="navbar-nav me-auto gap-2">
                <li class="nav-item"><a class="nav-link" href="/studio_tatuagem/index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="/studio_tatuagem/pages/agendamentos.php">Agenda</a></li>
                <li class="nav-item"><a class="nav-link" href="/studio_tatuagem/pages/clientes.php">Clientes</a></li>
                <li class="nav-item"><a class="nav-link" href="/studio_tatuagem/pages/profissionais.php">Profissionais</a></li>
                <li class="nav-item"><a class="nav-link" href="/studio_tatuagem/pages/estoque.php">Estoque</a></li>
                <li class="nav-item"><a class="nav-link" href="/studio_tatuagem/pages/relatorios.php">Relatórios</a></li>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <small class="text-secondary"><i class="bi bi-person-circle"></i> <?= htmlspecialchars($_SESSION['usuario_nome'] ?? '') ?></small>
                <a href="/studio_tatuagem/actions/logout.php" class="btn btn-sm btn-outline-danger">Sair</a>
            </div>
        </div>
    </div>
</nav>

<div class="container">
    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['tipo'] ?> alert-dismissible fade show">
            <?= htmlspecialchars($_SESSION['flash']['mensagem']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>