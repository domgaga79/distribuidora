<?php
require_once __DIR__ . '/../includes/layout.php';
require_login();

$pdo = db();
$today = date('Y-m-d');
$monthStart = date('Y-m-01');

$vendasHoje = (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE DATE(criado_em)=CURDATE() AND status <> 'cancelado'")->fetchColumn();
$vendasMes = (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE criado_em >= DATE_FORMAT(CURDATE(), '%Y-%m-01') AND status <> 'cancelado'")->fetchColumn();
$fiadoAberto = (float)$pdo->query("SELECT COALESCE(SUM(valor_aberto),0) FROM contas_receber WHERE status IN ('aberta','parcial')")->fetchColumn();
$pedidosPendentes = (int)$pdo->query("SELECT COUNT(*) FROM pedidos WHERE status IN ('pendente','separando','saiu_para_entrega')")->fetchColumn();
$estoqueBaixo = (int)$pdo->query("SELECT COUNT(*) FROM produtos WHERE ativo=1 AND estoque_atual <= estoque_minimo")->fetchColumn();
$lucroMes = (float)$pdo->query("SELECT COALESCE(SUM((pi.preco_unitario - pi.custo_unitario) * pi.quantidade),0) FROM pedido_itens pi JOIN pedidos p ON p.id=pi.pedido_id WHERE p.status <> 'cancelado' AND p.criado_em >= DATE_FORMAT(CURDATE(), '%Y-%m-01')")->fetchColumn();
$despesasMes = (float)$pdo->query("SELECT COALESCE(SUM(valor),0) FROM despesas WHERE data_despesa >= DATE_FORMAT(CURDATE(), '%Y-%m-01')")->fetchColumn();
$cash = current_open_cash();

$recentes = $pdo->query("SELECT p.*, c.nome AS cliente_nome FROM pedidos p LEFT JOIN clientes c ON c.id=p.cliente_id ORDER BY p.id DESC LIMIT 8")->fetchAll();
$maisVendidos = $pdo->query("SELECT pr.nome, SUM(pi.quantidade) qtd, SUM(pi.total) total FROM pedido_itens pi JOIN produtos pr ON pr.id=pi.produto_id JOIN pedidos p ON p.id=pi.pedido_id WHERE p.status <> 'cancelado' GROUP BY pr.id, pr.nome ORDER BY qtd DESC LIMIT 6")->fetchAll();
$baixo = $pdo->query("SELECT nome, estoque_atual, estoque_minimo, unidade FROM produtos WHERE ativo=1 AND estoque_atual <= estoque_minimo ORDER BY estoque_atual ASC LIMIT 8")->fetchAll();

layout_start('Dashboard');
page_header('Dashboard', 'Visão geral da operação da distribuidora.');
?>
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="metric"><span>Vendas hoje</span><strong><?= money($vendasHoje) ?></strong><small><?= date('d/m/Y') ?></small></div></div>
    <div class="col-6 col-lg-3"><div class="metric"><span>Vendas no mês</span><strong><?= money($vendasMes) ?></strong><small>desde <?= date('01/m/Y') ?></small></div></div>
    <div class="col-6 col-lg-3"><div class="metric"><span>Fiado aberto</span><strong><?= money($fiadoAberto) ?></strong><small>contas a receber</small></div></div>
    <div class="col-6 col-lg-3"><div class="metric"><span>Lucro bruto mês</span><strong><?= money($lucroMes - $despesasMes) ?></strong><small>lucro bruto - despesas</small></div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="quick-actions">
            <a href="<?= url('novo_pedido.php') ?>"><span>🧾</span>Novo pedido</a>
            <a href="<?= url('caixa.php') ?>"><span>💵</span><?= $cash ? 'Ver caixa' : 'Abrir caixa' ?></a>
            <a href="<?= url('estoque.php') ?>"><span>📋</span>Estoque</a>
            <a href="<?= url('contas_receber.php') ?>"><span>🧮</span>Fiado</a>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="cardx h-100"><div class="cardx-body d-flex justify-content-between align-items-center">
            <div><div class="mini-muted">Operação</div><strong><?= $pedidosPendentes ?> pedidos pendentes</strong><br><span class="mini-muted"><?= $estoqueBaixo ?> produtos com estoque baixo</span></div>
            <div class="display-5">⚡</div>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="cardx">
            <div class="cardx-header"><strong>Pedidos recentes</strong><a href="<?= url('pedidos.php') ?>" class="btn btn-sm btn-soft">Ver todos</a></div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>#</th><th>Cliente</th><th>Status</th><th>Total</th><th>Data</th></tr></thead>
                    <tbody>
                    <?php foreach ($recentes as $p): ?>
                        <tr>
                            <td><a href="<?= url('pedido_ver.php?id='.(int)$p['id']) ?>">#<?= (int)$p['id'] ?></a></td>
                            <td><?= e($p['cliente_nome'] ?: $p['cliente_nome_snapshot'] ?: 'Balcão') ?></td>
                            <td><?= status_badge($p['status']) ?></td>
                            <td><?= money($p['total']) ?></td>
                            <td><?= date('d/m H:i', strtotime($p['criado_em'])) ?></td>
                        </tr>
                    <?php endforeach; if (!$recentes): ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">Nenhum pedido lançado ainda.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="cardx mb-3">
            <div class="cardx-header"><strong>Mais vendidos</strong></div>
            <div class="cardx-body">
                <?php foreach ($maisVendidos as $m): ?>
                    <div class="d-flex justify-content-between border-bottom py-2"><span><?= e($m['nome']) ?></span><strong><?= (float)$m['qtd'] ?> un · <?= money($m['total']) ?></strong></div>
                <?php endforeach; if (!$maisVendidos): ?><p class="text-muted mb-0">Sem vendas registradas.</p><?php endif; ?>
            </div>
        </div>
        <div class="cardx">
            <div class="cardx-header"><strong>Estoque baixo</strong></div>
            <div class="cardx-body">
                <?php foreach ($baixo as $b): ?>
                    <div class="d-flex justify-content-between border-bottom py-2"><span><?= e($b['nome']) ?></span><strong><?= (float)$b['estoque_atual'] ?> <?= e($b['unidade']) ?></strong></div>
                <?php endforeach; if (!$baixo): ?><p class="text-muted mb-0">Nenhum produto abaixo do mínimo.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php layout_end(); ?>
