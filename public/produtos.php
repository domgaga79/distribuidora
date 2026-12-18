<?php
require_once __DIR__ . '/../includes/layout.php';
require_role(['admin','estoque']);
$pdo = db();

if (method_post()) {
    verify_csrf();
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'salvar') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            trim($_POST['nome'] ?? ''),
            trim($_POST['categoria'] ?? ''),
            trim($_POST['marca'] ?? ''),
            trim($_POST['unidade'] ?? 'un'),
            trim($_POST['codigo_barras'] ?? ''),
            decimal_br_to_float($_POST['preco_custo'] ?? 0),
            decimal_br_to_float($_POST['preco_venda'] ?? 0),
            decimal_br_to_float($_POST['preco_atacado'] ?? 0),
            decimal_br_to_float($_POST['estoque_atual'] ?? 0),
            decimal_br_to_float($_POST['estoque_minimo'] ?? 0),
            isset($_POST['retornavel']) ? 1 : 0,
            isset($_POST['ativo']) ? 1 : 0,
        ];
        if ($data[0] === '') {
            flash('error', 'Informe o nome do produto.');
        } else {
            if ($id > 0) {
                $data[] = $id;
                $pdo->prepare('UPDATE produtos SET nome=?, categoria=?, marca=?, unidade=?, codigo_barras=?, preco_custo=?, preco_venda=?, preco_atacado=?, estoque_atual=?, estoque_minimo=?, retornavel=?, ativo=?, atualizado_em=NOW() WHERE id=?')->execute($data);
                log_action('produto_atualizado', 'produtos', $id);
                flash('success', 'Produto atualizado.');
            } else {
                $pdo->prepare('INSERT INTO produtos (nome,categoria,marca,unidade,codigo_barras,preco_custo,preco_venda,preco_atacado,estoque_atual,estoque_minimo,retornavel,ativo) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')->execute($data);
                log_action('produto_criado', 'produtos', (int)$pdo->lastInsertId());
                flash('success', 'Produto cadastrado.');
            }
        }
        redirect('produtos.php');
    }
    if ($acao === 'toggle') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('UPDATE produtos SET ativo = IF(ativo=1,0,1), atualizado_em=NOW() WHERE id=?')->execute([$id]);
        flash('success', 'Status do produto alterado.');
        redirect('produtos.php');
    }
}

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM produtos WHERE id=?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
$q = trim($_GET['q'] ?? '');
$params = [];
$where = '1=1';
if ($q !== '') {
    $where .= ' AND (nome LIKE ? OR categoria LIKE ? OR marca LIKE ? OR codigo_barras LIKE ?)';
    $like = '%' . $q . '%';
    $params = [$like,$like,$like,$like];
}
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE $where ORDER BY ativo DESC, nome ASC");
$stmt->execute($params);
$produtos = $stmt->fetchAll();

layout_start('Produtos');
page_header('Produtos', 'Cadastro de bebidas, fardos, gelo, carvão, descartáveis e itens vendidos.');
?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="cardx">
            <div class="cardx-header"><strong><?= $edit ? 'Editar produto' : 'Novo produto' ?></strong></div>
            <div class="cardx-body">
                <form method="post">
                    <?= csrf_field() ?><input type="hidden" name="acao" value="salvar"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
                    <div class="mb-2"><label class="form-label">Nome</label><input class="form-control" name="nome" value="<?= e($edit['nome'] ?? '') ?>" required></div>
                    <div class="row g-2">
                        <div class="col-12 col-sm-6"><label class="form-label">Categoria</label><input class="form-control" name="categoria" value="<?= e($edit['categoria'] ?? '') ?>" placeholder="Cerveja"></div>
                        <div class="col-12 col-sm-6"><label class="form-label">Marca</label><input class="form-control" name="marca" value="<?= e($edit['marca'] ?? '') ?>"></div>
                    </div>
                    <div class="row g-2 mt-1">
                        <div class="col-12 col-sm-5"><label class="form-label">Unidade</label><input class="form-control" name="unidade" value="<?= e($edit['unidade'] ?? 'un') ?>"></div>
                        <div class="col-12 col-sm-7"><label class="form-label">Código barras</label><input class="form-control" name="codigo_barras" value="<?= e($edit['codigo_barras'] ?? '') ?>"></div>
                    </div>
                    <div class="row g-2 mt-1">
                        <div class="col-12 col-sm-4"><label class="form-label">Custo</label><input class="form-control" name="preco_custo" value="<?= e((string)($edit['preco_custo'] ?? '0.00')) ?>"></div>
                        <div class="col-12 col-sm-4"><label class="form-label">Venda</label><input class="form-control" name="preco_venda" value="<?= e((string)($edit['preco_venda'] ?? '0.00')) ?>"></div>
                        <div class="col-12 col-sm-4"><label class="form-label">Atacado</label><input class="form-control" name="preco_atacado" value="<?= e((string)($edit['preco_atacado'] ?? '0.00')) ?>"></div>
                    </div>
                    <div class="row g-2 mt-1">
                        <div class="col-12 col-sm-6"><label class="form-label">Estoque atual</label><input class="form-control" name="estoque_atual" value="<?= e((string)($edit['estoque_atual'] ?? '0')) ?>"></div>
                        <div class="col-12 col-sm-6"><label class="form-label">Estoque mínimo</label><input class="form-control" name="estoque_minimo" value="<?= e((string)($edit['estoque_minimo'] ?? '0')) ?>"></div>
                    </div>
                    <div class="produto-checks my-3">
                        <label class="form-check"><input class="form-check-input" type="checkbox" name="retornavel" <?= !empty($edit['retornavel']) ? 'checked' : '' ?>> Retornável</label>
                        <label class="form-check"><input class="form-check-input" type="checkbox" name="ativo" <?= !isset($edit['ativo']) || (int)$edit['ativo'] === 1 ? 'checked' : '' ?>> Ativo</label>
                    </div>
                    <button class="btn btn-brand w-100">Salvar produto</button>
                    <?php if ($edit): ?><a class="btn btn-soft w-100 mt-2" href="<?= url('produtos.php') ?>">Cancelar edição</a><?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="cardx produtos-lista-card">
            <div class="cardx-header produtos-card-header">
                <strong>Lista de produtos</strong>
                <form class="produtos-search" method="get">
                    <input class="form-control form-control-sm" name="q" placeholder="Buscar produto" value="<?= e($q) ?>">
                    <button class="btn btn-sm btn-soft">Filtrar</button>
                </form>
            </div>
            <div class="table-responsive produtos-table-area">
                <table class="table table-hover mb-0 produtos-table">
                    <thead><tr><th>Produto</th><th>Preço</th><th>Estoque</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($produtos as $p): $danger=(float)$p['estoque_atual'] <= 0; $low=(float)$p['estoque_atual'] <= (float)$p['estoque_minimo']; ?>
                    <tr class="<?= $danger?'danger-stock':($low?'low-stock':'') ?>">
                        <td><strong><?= e($p['nome']) ?></strong><br><span class="mini-muted"><?= e(trim(($p['categoria'] ?: '').' '.$p['marca'])) ?></span></td>
                        <td><?= money($p['preco_venda']) ?><br><span class="mini-muted">custo <?= money($p['preco_custo']) ?></span></td>
                        <td><strong><?= (float)$p['estoque_atual'] ?></strong> <?= e($p['unidade']) ?><br><span class="mini-muted">mín. <?= (float)$p['estoque_minimo'] ?></span></td>
                        <td><?= (int)$p['ativo'] ? '<span class="badge text-bg-success">ATIVO</span>' : '<span class="badge text-bg-secondary">INATIVO</span>' ?></td>
                        <td class="text-end produto-acoes">
                            <a class="btn btn-sm btn-soft" href="<?= url('produtos.php?edit='.(int)$p['id']) ?>">Editar</a>
                            <form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="acao" value="toggle"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-sm btn-outline-secondary">Ativar/Inativar</button></form>
                        </td>
                    </tr>
                    <?php endforeach; if (!$produtos): ?><tr><td colspan="5" class="text-center py-4 text-muted">Nenhum produto encontrado.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="produtos-mobile-list">
                <?php foreach ($produtos as $p):
                    $danger=(float)$p['estoque_atual'] <= 0;
                    $low=(float)$p['estoque_atual'] <= (float)$p['estoque_minimo'];
                    $statusHtml = (int)$p['ativo'] ? '<span class="badge text-bg-success">ATIVO</span>' : '<span class="badge text-bg-secondary">INATIVO</span>';
                ?>
                    <div class="produto-mobile-card <?= $danger?'danger-stock':($low?'low-stock':'') ?>">
                        <div class="produto-mobile-top">
                            <div class="produto-mobile-title">
                                <strong><?= e($p['nome']) ?></strong>
                                <span><?= e(trim(($p['categoria'] ?: '').' '.$p['marca'])) ?></span>
                            </div>
                            <div class="produto-mobile-status"><?= $statusHtml ?></div>
                        </div>
                        <div class="produto-mobile-grid">
                            <div><small>Venda</small><b><?= money($p['preco_venda']) ?></b></div>
                            <div><small>Custo</small><b><?= money($p['preco_custo']) ?></b></div>
                            <div><small>Estoque</small><b><?= (float)$p['estoque_atual'] ?> <?= e($p['unidade']) ?></b></div>
                            <div><small>Mínimo</small><b><?= (float)$p['estoque_minimo'] ?></b></div>
                        </div>
                        <div class="produto-mobile-actions">
                            <a class="btn btn-sm btn-soft" href="<?= url('produtos.php?edit='.(int)$p['id']) ?>">Editar</a>
                            <form method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="acao" value="toggle">
                                <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                <button class="btn btn-sm btn-outline-secondary"><?= (int)$p['ativo'] ? 'Inativar' : 'Ativar' ?></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; if (!$produtos): ?>
                    <div class="produto-mobile-empty text-center py-4 text-muted">Nenhum produto encontrado.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php layout_end(); ?>
