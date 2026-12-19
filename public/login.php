<?php
// Credenciais publicas de exemplo: somente no ambiente de demonstracao.
$bacuriDemo = getenv('BACURI_DEMO') === '1';
$demoEmail = $bacuriDemo ? 'admin@bacuridigital.com' : '';
$demoPass = $bacuriDemo ? '123456' : '';
require_once __DIR__ . '/../includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

if (method_post()) {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $senha = (string)($_POST['senha'] ?? '');
    if (login_attempt($email, $senha)) {
        redirect('dashboard.php');
    }
    flash('error', 'E-mail ou senha inválidos.');
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Entrar · Distribuidora Express</title>
    <meta property="og:title" content="Distribuidora Express">
    <meta property="og:description" content="Controle completo para distribuidoras de bebidas.">
    <meta name="theme-color" content="#0f172a">
    <link rel="icon" href="<?= url('assets/img/favicon.svg') ?>" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('assets/css/app.css') ?>?v=<?= APP_VERSION ?>">
</head>
<body class="login-page">
    <div class="login-card">
        <div class="login-brand">
            <div class="logo">🍻</div>
            <h1>Distribuidora Express</h1>
            <p>Vendas, estoque, caixa, fiado e entregas.</p>
        </div>
        <?php render_flash(); ?>
        <form method="post" autocomplete="on">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input class="form-control" type="email" name="email" required autofocus value="<?= htmlspecialchars($demoEmail, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input class="form-control" type="password" name="senha" required value="<?= htmlspecialchars($demoPass, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <button class="btn btn-brand w-100 py-2">Entrar</button>
                <?php if ($bacuriDemo): ?>
            <div style="margin-top:16px;font-size:.85rem;line-height:1.5" role="note">
                <strong>Acesso de demonstração</strong><br>
                E-mail: <code><?= htmlspecialchars($demoEmail, ENT_QUOTES, 'UTF-8') ?></code><br>
                Senha: <code><?= htmlspecialchars($demoPass, ENT_QUOTES, 'UTF-8') ?></code>
            </div>
        <?php endif; ?>
    </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
