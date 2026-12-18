<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function nav_items(): array
{
    return [
        ['dashboard.php', '📊', 'Dashboard', ['admin','caixa','estoque','vendedor','financeiro','entregador']],
        ['novo_pedido.php', '🧾', 'Novo pedido', ['admin','caixa','vendedor']],
        ['pedidos.php', '📦', 'Pedidos', ['admin','caixa','estoque','vendedor','entregador']],
        ['produtos.php', '🍻', 'Produtos', ['admin','estoque']],
        ['clientes.php', '👥', 'Clientes', ['admin','caixa','vendedor','financeiro']],
        ['fornecedores.php', '🚚', 'Fornecedores', ['admin','estoque','financeiro']],
        ['estoque.php', '📋', 'Estoque', ['admin','estoque']],
        ['compras.php', '🛒', 'Compras', ['admin','estoque','financeiro']],
        ['caixa.php', '💵', 'Caixa', ['admin','caixa','financeiro']],
        ['contas_receber.php', '🧮', 'Fiado', ['admin','caixa','financeiro']],
        ['entregas.php', '🏍️', 'Entregas', ['admin','entregador','caixa','vendedor']],
        ['vasilhames.php', '♻️', 'Vasilhames', ['admin','caixa','estoque','vendedor']],
        ['despesas.php', '📉', 'Despesas', ['admin','financeiro']],
        ['relatorios.php', '📈', 'Relatórios', ['admin','financeiro']],
        ['usuarios.php', '🔐', 'Usuários', ['admin']],
        ['configuracoes.php', '⚙️', 'Configurações', ['admin']],
    ];
}

function layout_start(string $title = ''): void
{
    $u = user();
    $empresa = setting('empresa_nome', APP_NAME);
    $pageTitle = $title ? $title . ' · ' . $empresa : $empresa;
    $current = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $cash = is_logged_in() ? current_open_cash() : null;
    ?>
    <!doctype html>
    <html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($pageTitle) ?></title>
        <meta name="description" content="Controle completo para distribuidoras de bebidas: vendas, estoque, caixa, fiado, entregas e vasilhames.">
        <meta property="og:title" content="<?= e($pageTitle) ?>">
        <meta property="og:description" content="Sistema Bacuri para controle de distribuidora de bebidas.">
        <meta property="og:type" content="website">
        <meta name="theme-color" content="#0f172a">
        <link rel="icon" href="<?= url('assets/img/favicon.svg') ?>" type="image/svg+xml">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="<?= url('assets/css/app.css') ?>?v=<?= APP_VERSION ?>">
    </head>
    <body>
    <?php if (is_logged_in()): ?>
        <div class="app-shell">
            <aside class="sidebar">
                <a class="brand" href="<?= url('dashboard.php') ?>">
                    <span class="brand-mark">🍻</span>
                    <span><strong>Distribuidora</strong><small>Express</small></span>
                </a>
                <nav class="nav flex-column gap-1">
                    <?php foreach (nav_items() as [$href, $icon, $label, $roles]): ?>
                        <?php if (has_role($roles)): ?>
                            <a class="nav-link <?= $current === $href ? 'active' : '' ?>" href="<?= url($href) ?>">
                                <span><?= $icon ?></span><span><?= e($label) ?></span>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </nav>
            </aside>
            <main class="main-content">
                <header class="topbar">
                    <button class="btn btn-sm btn-outline-light mobile-menu-btn" type="button" data-toggle-sidebar>☰ Menu</button>
                    <div class="topbar-title">
                        <span class="empresa"><?= e($empresa) ?></span>
                        <?php if ($cash): ?>
                            <span class="cash-pill open">Caixa aberto #<?= (int)$cash['id'] ?></span>
                        <?php else: ?>
                            <span class="cash-pill closed">Caixa fechado</span>
                        <?php endif; ?>
                    </div>
                    <div class="userbox">
                        <span><?= e($u['nome'] ?? '') ?></span>
                        <a class="btn btn-sm btn-outline-light" href="<?= url('logout.php') ?>">Sair</a>
                    </div>
                </header>
                <section class="content-wrap">
                    <?php render_flash(); ?>
    <?php endif; ?>
    <?php
}

function layout_end(): void
{
    if (is_logged_in()): ?>
                </section>
            </main>
        </div>
    <?php endif; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= url('assets/js/app.js') ?>?v=<?= APP_VERSION ?>"></script>
    </body>
    </html>
    <?php
}

function page_header(string $title, string $subtitle = '', string $actionHtml = ''): void
{
    ?>
    <div class="page-header">
        <div>
            <h1><?= e($title) ?></h1>
            <?php if ($subtitle): ?><p><?= e($subtitle) ?></p><?php endif; ?>
        </div>
        <?php if ($actionHtml): ?><div class="page-actions"><?= $actionHtml ?></div><?php endif; ?>
    </div>
    <?php
}
