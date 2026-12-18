<?php
declare(strict_types=1);

$brand = 'Distribuidora Express';
$company = 'Bacuri Digital';
$whatsapp = '5571993143374';

$mensagem = rawurlencode(
    'Olá, Bacuri Digital! Quero conhecer o Distribuidora Express para controlar minha distribuidora de bebidas.'
);

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$path = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
$baseUrl = $scheme . '://' . $host . ($path === '/' ? '' : $path);

$pageTitle = $brand . ' | Sistema para Distribuidoras de Bebidas';
$pageDescription = 'Controle estoque, vendas, clientes, entregas, caixa e relatórios da sua distribuidora de bebidas em um sistema simples, moderno e completo.';
$ogImage = $baseUrl . '/assets/og-distribuidora-express.png';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta name="theme-color" content="#0f172a">

    <meta property="og:title" content="<?= htmlspecialchars($pageTitle) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($pageDescription) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= htmlspecialchars($baseUrl . '/landing-page.php') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">

    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' rx='22' fill='%230f172a'/%3E%3Ctext x='50' y='64' font-size='54' text-anchor='middle'%3E%F0%9F%8D%BA%3C/text%3E%3C/svg%3E">

    <style>
        :root {
            --bg: #07111f;
            --bg-2: #0f172a;
            --card: rgba(15, 23, 42, .76);
            --card-solid: #111c31;
            --text: #f8fafc;
            --muted: #cbd5e1;
            --soft: #94a3b8;
            --line: rgba(148, 163, 184, .2);
            --primary: #f59e0b;
            --primary-2: #f97316;
            --green: #22c55e;
            --blue: #38bdf8;
            --danger: #ef4444;
            --radius: 24px;
            --shadow: 0 24px 70px rgba(0, 0, 0, .35);
            --container: 1160px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            margin: 0;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(245, 158, 11, .22), transparent 32rem),
                radial-gradient(circle at top right, rgba(56, 189, 248, .16), transparent 34rem),
                linear-gradient(180deg, #07111f 0%, #0f172a 48%, #08111f 100%);
            color: var(--text);
            overflow-x: hidden;
        }

        body.menu-open {
            overflow: hidden;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img, svg {
            max-width: 100%;
        }

        .container {
            width: min(100% - 32px, var(--container));
            margin: 0 auto;
        }

        .section {
            padding: 88px 0;
            scroll-margin-top: 96px;
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(18px);
            background: rgba(7, 17, 31, .74);
            border-bottom: 1px solid var(--line);
        }

        .nav {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            background:
                linear-gradient(135deg, rgba(245, 158, 11, .95), rgba(249, 115, 22, .9));
            color: #111827;
            box-shadow: 0 12px 32px rgba(249, 115, 22, .25);
            position: relative;
            overflow: hidden;
            flex: 0 0 auto;
        }

        .brand-mark::after,
        .btn-primary::after,
        .shine::after {
            content: "";
            position: absolute;
            top: -60%;
            left: -80%;
            width: 44%;
            height: 220%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.72), transparent);
            transform: rotate(25deg);
            animation: shineMove 4.2s ease-in-out infinite;
        }

        @keyframes shineMove {
            0%, 45% { left: -90%; opacity: 0; }
            55% { opacity: .95; }
            78%, 100% { left: 140%; opacity: 0; }
        }

        .brand-text {
            min-width: 0;
            line-height: 1.05;
        }

        .brand-text strong {
            display: block;
            font-size: 1.05rem;
            letter-spacing: -.02em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .brand-text span {
            display: block;
            margin-top: 3px;
            font-size: .78rem;
            color: var(--soft);
        }

        .nav-links {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
        }

        .nav-links a {
            font-size: .93rem;
            color: var(--muted);
            padding: 10px 12px;
            border-radius: 999px;
            transition: .2s ease;
            white-space: nowrap;
        }

        .nav-links a:hover {
            color: #fff;
            background: rgba(255,255,255,.08);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu-toggle {
            display: none;
            border: 1px solid var(--line);
            color: var(--text);
            background: rgba(255,255,255,.06);
            border-radius: 14px;
            padding: 10px 12px;
            font-size: .95rem;
            cursor: pointer;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 1px solid transparent;
            border-radius: 999px;
            padding: 12px 18px;
            font-weight: 750;
            font-size: .94rem;
            cursor: pointer;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            position: relative;
            overflow: hidden;
            color: #111827;
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            box-shadow: 0 14px 36px rgba(249, 115, 22, .28);
        }

        .btn-outline {
            color: #f8fafc;
            border-color: var(--line);
            background: rgba(255,255,255,.06);
        }

        .btn-green {
            color: #052e16;
            background: linear-gradient(135deg, #86efac, #22c55e);
            box-shadow: 0 14px 36px rgba(34, 197, 94, .18);
        }

        .hero {
            position: relative;
            padding: 92px 0 72px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.02fr) minmax(320px, .98fr);
            align-items: center;
            gap: 46px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 13px;
            border: 1px solid rgba(245, 158, 11, .28);
            border-radius: 999px;
            background: rgba(245, 158, 11, .11);
            color: #fde68a;
            font-size: .9rem;
            margin-bottom: 22px;
        }

        h1 {
            margin: 0;
            font-size: clamp(2.45rem, 5vw, 5rem);
            line-height: .96;
            letter-spacing: -.07em;
        }

        .gradient-text {
            background: linear-gradient(135deg, #fef3c7, #f59e0b 52%, #fb923c);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero p {
            margin: 22px 0 0;
            max-width: 650px;
            color: var(--muted);
            font-size: 1.12rem;
            line-height: 1.72;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 30px;
        }

        .hero-points {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-top: 30px;
        }

        .hero-point {
            min-width: 0;
            border: 1px solid var(--line);
            background: rgba(255,255,255,.055);
            border-radius: 18px;
            padding: 14px;
        }

        .hero-point strong {
            display: block;
            font-size: 1.25rem;
        }

        .hero-point span {
            display: block;
            margin-top: 4px;
            color: var(--soft);
            font-size: .86rem;
            line-height: 1.35;
        }

        .panel {
            border: 1px solid rgba(255,255,255,.12);
            background:
                linear-gradient(180deg, rgba(255,255,255,.09), rgba(255,255,255,.035)),
                rgba(15, 23, 42, .72);
            border-radius: 32px;
            box-shadow: var(--shadow);
            overflow: hidden;
            position: relative;
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px;
            border-bottom: 1px solid var(--line);
            background: rgba(15, 23, 42, .8);
        }

        .dots {
            display: flex;
            gap: 7px;
        }

        .dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: var(--line);
        }

        .dot:nth-child(1) { background: #ef4444; }
        .dot:nth-child(2) { background: #f59e0b; }
        .dot:nth-child(3) { background: #22c55e; }

        .panel-body {
            padding: 20px;
        }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .metric {
            min-width: 0;
            border: 1px solid var(--line);
            background: rgba(255,255,255,.055);
            border-radius: 20px;
            padding: 16px;
        }

        .metric small {
            display: block;
            color: var(--soft);
            font-size: .78rem;
        }

        .metric strong {
            display: block;
            margin-top: 8px;
            font-size: 1.35rem;
            letter-spacing: -.03em;
        }

        .metric span {
            display: inline-flex;
            margin-top: 10px;
            border-radius: 999px;
            padding: 5px 9px;
            font-size: .78rem;
            color: #bbf7d0;
            background: rgba(34, 197, 94, .13);
        }

        .order-card {
            margin-top: 14px;
            border: 1px solid var(--line);
            background: rgba(2, 6, 23, .34);
            border-radius: 22px;
            padding: 16px;
        }

        .order-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 0;
            border-bottom: 1px dashed rgba(148, 163, 184, .22);
        }

        .order-line:last-child {
            border-bottom: 0;
        }

        .order-line div {
            min-width: 0;
        }

        .order-line strong {
            display: block;
            font-size: .94rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .order-line small {
            display: block;
            margin-top: 3px;
            color: var(--soft);
        }

        .status {
            flex: 0 0 auto;
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 6px 9px;
            font-size: .76rem;
            font-weight: 750;
        }

        .status.ok {
            color: #bbf7d0;
            background: rgba(34, 197, 94, .16);
        }

        .status.warn {
            color: #fed7aa;
            background: rgba(249, 115, 22, .17);
        }

        .status.info {
            color: #bae6fd;
            background: rgba(56, 189, 248, .15);
        }

        .section-title {
            max-width: 760px;
            margin-bottom: 34px;
        }

        .eyebrow {
            color: #fbbf24;
            font-weight: 750;
            font-size: .92rem;
            text-transform: uppercase;
            letter-spacing: .12em;
            margin-bottom: 10px;
        }

        h2 {
            margin: 0;
            font-size: clamp(2rem, 4vw, 3.4rem);
            line-height: 1.02;
            letter-spacing: -.055em;
        }

        .section-title p {
            margin: 16px 0 0;
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.7;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .card {
            min-width: 0;
            border: 1px solid var(--line);
            background: linear-gradient(180deg, rgba(255,255,255,.07), rgba(255,255,255,.035));
            border-radius: var(--radius);
            padding: 24px;
            box-shadow: 0 14px 44px rgba(0,0,0,.16);
        }

        .card-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 16px;
            background: rgba(245, 158, 11, .13);
            border: 1px solid rgba(245, 158, 11, .22);
            font-size: 1.45rem;
            margin-bottom: 16px;
        }

        .card h3 {
            margin: 0;
            font-size: 1.18rem;
            letter-spacing: -.025em;
        }

        .card p {
            margin: 10px 0 0;
            color: var(--muted);
            line-height: 1.6;
            font-size: .96rem;
        }

        .split {
            display: grid;
            grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr);
            gap: 28px;
            align-items: center;
        }

        .feature-list {
            display: grid;
            gap: 12px;
        }

        .feature {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 16px;
            border: 1px solid var(--line);
            border-radius: 20px;
            background: rgba(255,255,255,.045);
        }

        .feature b {
            display: block;
            margin-bottom: 4px;
        }

        .feature span {
            color: var(--muted);
            line-height: 1.55;
            font-size: .95rem;
        }

        .check {
            width: 30px;
            height: 30px;
            border-radius: 999px;
            background: rgba(34, 197, 94, .16);
            color: #86efac;
            display: grid;
            place-items: center;
            flex: 0 0 auto;
            font-weight: 800;
        }

        .flow {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            counter-reset: step;
        }

        .step {
            border: 1px solid var(--line);
            background: rgba(255,255,255,.045);
            border-radius: 22px;
            padding: 20px;
            position: relative;
            min-width: 0;
        }

        .step::before {
            counter-increment: step;
            content: counter(step);
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-2));
            color: #111827;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .step strong {
            display: block;
            font-size: 1rem;
        }

        .step span {
            display: block;
            margin-top: 8px;
            color: var(--muted);
            line-height: 1.55;
            font-size: .94rem;
        }

        .pricing {
            border: 1px solid rgba(245, 158, 11, .28);
            background:
                radial-gradient(circle at top right, rgba(245, 158, 11, .18), transparent 26rem),
                rgba(255,255,255,.045);
            border-radius: 32px;
            padding: 28px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 24px;
            align-items: center;
        }

        .price-box {
            border: 1px solid var(--line);
            background: rgba(2, 6, 23, .36);
            border-radius: 26px;
            padding: 24px;
        }

        .price-box small {
            color: var(--soft);
        }

        .price-box strong {
            display: block;
            margin-top: 8px;
            font-size: 2.15rem;
            letter-spacing: -.06em;
        }

        .price-box ul {
            list-style: none;
            padding: 0;
            margin: 18px 0 0;
            display: grid;
            gap: 10px;
            color: var(--muted);
        }

        .price-box li::before {
            content: "✓";
            color: #86efac;
            margin-right: 8px;
            font-weight: 800;
        }

        .faq {
            display: grid;
            gap: 12px;
        }

        details {
            border: 1px solid var(--line);
            background: rgba(255,255,255,.045);
            border-radius: 20px;
            padding: 18px 20px;
        }

        summary {
            cursor: pointer;
            font-weight: 750;
        }

        details p {
            color: var(--muted);
            line-height: 1.65;
            margin: 12px 0 0;
        }

        .cta {
            text-align: center;
            border: 1px solid rgba(245, 158, 11, .26);
            background:
                radial-gradient(circle at center, rgba(245, 158, 11, .2), transparent 28rem),
                rgba(255,255,255,.045);
            border-radius: 34px;
            padding: 46px 24px;
            overflow: hidden;
            position: relative;
        }

        .cta h2 {
            max-width: 780px;
            margin: 0 auto;
        }

        .cta p {
            max-width: 680px;
            margin: 16px auto 0;
            color: var(--muted);
            line-height: 1.65;
            font-size: 1.04rem;
        }

        .cta-actions {
            margin-top: 24px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .footer {
            padding: 34px 0 46px;
            color: var(--soft);
            border-top: 1px solid var(--line);
        }

        .footer-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
        }

        .floating-whatsapp {
            position: fixed;
            right: 18px;
            bottom: 18px;
            z-index: 60;
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            border-radius: 22px;
            background: linear-gradient(135deg, #86efac, #22c55e);
            color: #052e16;
            box-shadow: 0 16px 38px rgba(34, 197, 94, .32);
            font-size: 1.55rem;
        }

        @media (max-width: 980px) {
            .hero-grid,
            .split,
            .pricing {
                grid-template-columns: 1fr;
            }

            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .flow {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .nav-links {
                position: fixed;
                inset: 76px 12px auto 12px;
                display: none;
                flex-direction: column;
                align-items: stretch;
                padding: 14px;
                border: 1px solid var(--line);
                border-radius: 22px;
                background: rgba(7, 17, 31, .96);
                box-shadow: var(--shadow);
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links a {
                width: 100%;
                padding: 13px 14px;
                border-radius: 14px;
            }

            .menu-toggle {
                display: inline-flex;
            }
        }

        @media (max-width: 640px) {
            .container {
                width: min(100% - 22px, var(--container));
            }

            .section {
                padding: 64px 0;
            }

            .hero {
                padding: 58px 0 54px;
            }

            .nav {
                min-height: 68px;
            }

            .brand-mark {
                width: 42px;
                height: 42px;
                border-radius: 14px;
            }

            .brand-text strong {
                font-size: .98rem;
                max-width: 185px;
            }

            .brand-text span {
                display: none;
            }

            .nav-actions .btn-outline {
                display: none;
            }

            .btn {
                width: 100%;
                padding: 12px 16px;
            }

            .nav-actions .btn-primary {
                width: auto;
                padding: 10px 13px;
                font-size: .86rem;
            }

            .hero-actions,
            .cta-actions {
                align-items: stretch;
                flex-direction: column;
            }

            h1 {
                font-size: clamp(2.25rem, 12vw, 3.15rem);
            }

            .hero p {
                font-size: 1rem;
            }

            .hero-points,
            .metric-grid,
            .cards,
            .flow {
                grid-template-columns: 1fr;
            }

            .panel {
                border-radius: 24px;
            }

            .panel-body {
                padding: 14px;
            }

            .card,
            .pricing,
            .price-box {
                padding: 20px;
                border-radius: 22px;
            }

            .floating-whatsapp {
                width: 54px;
                height: 54px;
                right: 14px;
                bottom: 14px;
                border-radius: 19px;
            }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="container">
        <nav class="nav" aria-label="Menu principal">
            <a class="brand" href="#inicio" aria-label="<?= htmlspecialchars($brand) ?>">
                <span class="brand-mark shine">🍺</span>
                <span class="brand-text">
                    <strong><?= htmlspecialchars($brand) ?></strong>
                    <span>por <?= htmlspecialchars($company) ?></span>
                </span>
            </a>

            <div class="nav-links" id="navLinks">
                <a href="#funcionalidades">Funcionalidades</a>
                <a href="#controle">Controle</a>
                <a href="#fluxo">Fluxo</a>
                <a href="#implantacao">Implantação</a>
                <a href="#duvidas">Dúvidas</a>
            </div>

            <div class="nav-actions">
                <a class="btn btn-outline" href="login.php">Acessar sistema</a>
                <a class="btn btn-primary" href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>?text=<?= $mensagem ?>" target="_blank" rel="noopener">
                    Começar
                </a>
                <button class="menu-toggle" type="button" id="menuToggle" aria-label="Abrir menu">
                    ☰
                </button>
            </div>
        </nav>
    </div>
</header>

<main id="inicio">
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <div class="badge">🍻 Sistema completo para distribuidoras de bebidas</div>

                <h1>
                    Controle sua distribuidora com mais
                    <span class="gradient-text">velocidade, estoque e lucro.</span>
                </h1>

                <p>
                    O <?= htmlspecialchars($brand) ?> centraliza vendas, produtos, clientes, caixa,
                    entregas, contas a receber e relatórios em uma plataforma simples para usar no
                    computador, tablet ou celular.
                </p>

                <div class="hero-actions">
                    <a class="btn btn-primary" href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>?text=<?= $mensagem ?>" target="_blank" rel="noopener">
                        💬 Falar com a Bacuri
                    </a>
                    <a class="btn btn-outline" href="#funcionalidades">
                        Ver funcionalidades
                    </a>
                </div>

                <div class="hero-points">
                    <div class="hero-point">
                        <strong>Estoque</strong>
                        <span>Entradas, saídas e alerta de baixo estoque.</span>
                    </div>
                    <div class="hero-point">
                        <strong>Vendas</strong>
                        <span>Pedidos rápidos, caixa e controle financeiro.</span>
                    </div>
                    <div class="hero-point">
                        <strong>Entregas</strong>
                        <span>Organização por cliente, endereço e status.</span>
                    </div>
                </div>
            </div>

            <div class="panel" aria-label="Prévia do sistema">
                <div class="panel-header">
                    <strong>Painel da distribuidora</strong>
                    <span class="dots">
                        <span class="dot"></span>
                        <span class="dot"></span>
                        <span class="dot"></span>
                    </span>
                </div>

                <div class="panel-body">
                    <div class="metric-grid">
                        <div class="metric">
                            <small>Vendas hoje</small>
                            <strong>R$ 4.820</strong>
                            <span>+18% no dia</span>
                        </div>
                        <div class="metric">
                            <small>Pedidos abertos</small>
                            <strong>27</strong>
                            <span>12 em entrega</span>
                        </div>
                        <div class="metric">
                            <small>Itens em alerta</small>
                            <strong>8</strong>
                            <span>repor estoque</span>
                        </div>
                        <div class="metric">
                            <small>Recebíveis</small>
                            <strong>R$ 2.140</strong>
                            <span>clientes a prazo</span>
                        </div>
                    </div>

                    <div class="order-card">
                        <div class="order-line">
                            <div>
                                <strong>Fardo Skol 350ml</strong>
                                <small>Cliente: Mercado Central</small>
                            </div>
                            <span class="status ok">Pago</span>
                        </div>

                        <div class="order-line">
                            <div>
                                <strong>Água mineral 500ml</strong>
                                <small>Entrega: Bairro Centro</small>
                            </div>
                            <span class="status info">Rota</span>
                        </div>

                        <div class="order-line">
                            <div>
                                <strong>Refrigerante 2L</strong>
                                <small>Pedido balcão</small>
                            </div>
                            <span class="status warn">Aberto</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="funcionalidades">
        <div class="container">
            <div class="section-title">
                <div class="eyebrow">Funcionalidades</div>
                <h2>Tudo que uma distribuidora precisa para vender e controlar melhor.</h2>
                <p>
                    Uma operação de bebidas precisa de velocidade no atendimento, precisão no estoque
                    e clareza no caixa. A landing page apresenta o sistema com foco nesses diferenciais.
                </p>
            </div>

            <div class="cards">
                <article class="card">
                    <div class="card-icon">📦</div>
                    <h3>Produtos e estoque</h3>
                    <p>Cadastro de bebidas, categorias, marcas, preços, unidades, estoque mínimo e movimentações.</p>
                </article>

                <article class="card">
                    <div class="card-icon">🧾</div>
                    <h3>Pedidos e vendas</h3>
                    <p>Venda rápida no balcão, pedidos por cliente, pagamento à vista ou controle de fiado.</p>
                </article>

                <article class="card">
                    <div class="card-icon">🚚</div>
                    <h3>Controle de entregas</h3>
                    <p>Acompanhe pedidos em aberto, em separação, em rota, entregues ou cancelados.</p>
                </article>

                <article class="card">
                    <div class="card-icon">👥</div>
                    <h3>Clientes</h3>
                    <p>Cadastro com telefone, endereço, histórico de compras e saldo pendente.</p>
                </article>

                <article class="card">
                    <div class="card-icon">💰</div>
                    <h3>Caixa e financeiro</h3>
                    <p>Abertura e fechamento de caixa, formas de pagamento, despesas e recebimentos.</p>
                </article>

                <article class="card">
                    <div class="card-icon">📊</div>
                    <h3>Relatórios</h3>
                    <p>Resumo de vendas, produtos mais vendidos, estoque baixo, lucro estimado e contas pendentes.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section" id="controle">
        <div class="container split">
            <div class="section-title">
                <div class="eyebrow">Controle operacional</div>
                <h2>Menos caderno, menos erro e mais visão do negócio.</h2>
                <p>
                    O sistema foi pensado para o dia a dia real de distribuidoras: venda rápida,
                    baixa automática de estoque, clientes recorrentes e entregas organizadas.
                </p>
                <div class="hero-actions">
                    <a class="btn btn-green" href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>?text=<?= $mensagem ?>" target="_blank" rel="noopener">
                        Quero implantar
                    </a>
                </div>
            </div>

            <div class="feature-list">
                <div class="feature">
                    <span class="check">✓</span>
                    <div>
                        <b>Venda com baixa automática</b>
                        <span>Ao finalizar a venda, o estoque é atualizado conforme a quantidade vendida.</span>
                    </div>
                </div>

                <div class="feature">
                    <span class="check">✓</span>
                    <div>
                        <b>Pedidos por status</b>
                        <span>Organize pedidos em aberto, separados, em rota, entregues, pagos ou cancelados.</span>
                    </div>
                </div>

                <div class="feature">
                    <span class="check">✓</span>
                    <div>
                        <b>Clientes a prazo</b>
                        <span>Controle débitos, recebimentos e histórico para clientes que compram fiado.</span>
                    </div>
                </div>

                <div class="feature">
                    <span class="check">✓</span>
                    <div>
                        <b>Mobile-first</b>
                        <span>Interface adaptada para celular, evitando rolagem lateral e facilitando o uso no balcão.</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="fluxo">
        <div class="container">
            <div class="section-title">
                <div class="eyebrow">Fluxo simples</div>
                <h2>Da venda ao fechamento do caixa em poucos passos.</h2>
                <p>
                    O Distribuidora Express organiza a operação de forma objetiva para sua equipe vender,
                    separar, entregar e conferir o financeiro sem depender de planilhas soltas.
                </p>
            </div>

            <div class="flow">
                <div class="step">
                    <strong>Cadastre produtos</strong>
                    <span>Inclua bebidas, preços, categorias, unidades e quantidade inicial em estoque.</span>
                </div>

                <div class="step">
                    <strong>Registre a venda</strong>
                    <span>Monte o pedido por cliente, balcão ou entrega e escolha a forma de pagamento.</span>
                </div>

                <div class="step">
                    <strong>Acompanhe a entrega</strong>
                    <span>Atualize o status do pedido e mantenha a equipe alinhada com a rota.</span>
                </div>

                <div class="step">
                    <strong>Feche o caixa</strong>
                    <span>Confira vendas, recebimentos, despesas e relatórios do período.</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="implantacao">
        <div class="container">
            <div class="pricing">
                <div class="section-title" style="margin-bottom:0">
                    <div class="eyebrow">Implantação Bacuri</div>
                    <h2>Um sistema pronto para evoluir com sua distribuidora.</h2>
                    <p>
                        Desenvolvido em PHP, HTML, CSS, JavaScript e banco de dados MySQL/MariaDB,
                        com estrutura leve, responsiva e adequada para hospedagem compartilhada ou servidor dedicado.
                    </p>
                </div>

                <div class="price-box">
                    <small>Ideal para</small>
                    <strong>Distribuidoras</strong>
                    <ul>
                        <li>Bebidas, gás, água e conveniência</li>
                        <li>Controle de vendas e entregas</li>
                        <li>Estoque com alerta</li>
                        <li>Relatórios gerenciais</li>
                        <li>Suporte para melhorias sob demanda</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <section class="section" id="duvidas">
        <div class="container">
            <div class="section-title">
                <div class="eyebrow">Dúvidas frequentes</div>
                <h2>Perguntas comuns antes de implantar.</h2>
            </div>

            <div class="faq">
                <details>
                    <summary>O sistema funciona no celular?</summary>
                    <p>Sim. A interface é responsiva e foi pensada para uso no balcão, no caixa e na gestão pelo celular.</p>
                </details>

                <details>
                    <summary>Posso controlar clientes que compram a prazo?</summary>
                    <p>Sim. O sistema pode controlar clientes, histórico de compras, valores pendentes e recebimentos.</p>
                </details>

                <details>
                    <summary>O estoque baixa automaticamente?</summary>
                    <p>Sim. A baixa pode acontecer no momento da venda, ajudando a evitar divergência entre estoque físico e sistema.</p>
                </details>

                <details>
                    <summary>É possível personalizar para minha distribuidora?</summary>
                    <p>Sim. A Bacuri Digital pode adaptar telas, relatórios, campos, regras de estoque, impressão e fluxo de entrega conforme sua operação.</p>
                </details>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="cta">
                <h2>Quer transformar o controle da sua distribuidora?</h2>
                <p>
                    Fale com a Bacuri Digital e veja como o <?= htmlspecialchars($brand) ?>
                    pode organizar suas vendas, estoque, entregas e financeiro.
                </p>

                <div class="cta-actions">
                    <a class="btn btn-primary" href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>?text=<?= $mensagem ?>" target="_blank" rel="noopener">
                        💬 Chamar no WhatsApp
                    </a>
                    <a class="btn btn-outline" href="login.php">
                        Acessar sistema
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container footer-row">
        <div>
            <strong><?= htmlspecialchars($brand) ?></strong>
            <br>
            <span>Sistema de controle para distribuidoras de bebidas.</span>
        </div>

        <div>
            Desenvolvido por <?= htmlspecialchars($company) ?>.
        </div>
    </div>
</footer>

<a class="floating-whatsapp" href="https://wa.me/<?= htmlspecialchars($whatsapp) ?>?text=<?= $mensagem ?>" target="_blank" rel="noopener" aria-label="Falar no WhatsApp">
    💬
</a>

<script>
    const menuToggle = document.getElementById('menuToggle');
    const navLinks = document.getElementById('navLinks');

    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
            document.body.classList.toggle('menu-open', navLinks.classList.contains('active'));
        });

        navLinks.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('active');
                document.body.classList.remove('menu-open');
            });
        });
    }
</script>

</body>
</html>