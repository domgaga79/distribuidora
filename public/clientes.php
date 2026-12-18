<?php
require_once __DIR__ . '/../includes/layout.php';
require_role(['admin','caixa','vendedor','financeiro']);
$pdo = db();

if (method_post()) {
    verify_csrf();
    $acao = $_POST['acao'] ?? '';
    if ($acao === 'salvar') {
        $id = (int)($_POST['id'] ?? 0);
        $data = [
            trim($_POST['nome'] ?? ''), trim($_POST['documento'] ?? ''), trim($_POST['telefone'] ?? ''), trim($_POST['whatsapp'] ?? ''),
            trim($_POST['endereco'] ?? ''), trim($_POST['bairro'] ?? ''), trim($_POST['referencia'] ?? ''), trim($_POST['tipo'] ?? 'consumidor'),
            decimal_br_to_float($_POST['limite_credito'] ?? 0), isset($_POST['permite_fiado']) ? 1 : 0, trim($_POST['tabela_preco'] ?? 'varejo'), trim($_POST['observacoes'] ?? ''), isset($_POST['ativo']) ? 1 : 0
        ];
        if ($data[0] === '') { flash('error','Informe o nome do cliente.'); redirect('clientes.php'); }
        if ($id > 0) {
            $data[] = $id;
            $pdo->prepare('UPDATE clientes SET nome=?, documento=?, telefone=?, whatsapp=?, endereco=?, bairro=?, referencia=?, tipo=?, limite_credito=?, permite_fiado=?, tabela_preco=?, observacoes=?, ativo=?, atualizado_em=NOW() WHERE id=?')->execute($data);
            flash('success','Cliente atualizado.');
        } else {
            $pdo->prepare('INSERT INTO clientes (nome,documento,telefone,whatsapp,endereco,bairro,referencia,tipo,limite_credito,permite_fiado,tabela_preco,observacoes,ativo) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)')->execute($data);
            flash('success','Cliente cadastrado.');
        }
        redirect('clientes.php');
    }
}
$edit = null;
if (isset($_GET['edit'])) { $stmt=$pdo->prepare('SELECT * FROM clientes WHERE id=?'); $stmt->execute([(int)$_GET['edit']]); $edit=$stmt->fetch(); }
$q = trim($_GET['q'] ?? ''); $params=[]; $where='1=1';
if ($q !== '') { $where .= ' AND (nome LIKE ? OR telefone LIKE ? OR whatsapp LIKE ? OR bairro LIKE ?)'; $like="%$q%"; $params=[$like,$like,$like,$like]; }
$stmt=$pdo->prepare("SELECT c.*, COALESCE((SELECT SUM(valor_aberto) FROM contas_receber cr WHERE cr.cliente_id=c.id AND cr.status IN ('aberta','parcial')),0) AS saldo_aberto FROM clientes c WHERE $where ORDER BY c.ativo DESC, c.nome ASC"); $stmt->execute($params); $clientes=$stmt->fetchAll();
layout_start('Clientes'); page_header('Clientes','Cadastro, limite de crédito e controle de fiado.');
?>
<div class="row g-3">
<div class="col-lg-4"><div class="cardx"><div class="cardx-header"><strong><?= $edit?'Editar cliente':'Novo cliente' ?></strong></div><div class="cardx-body">
<form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="salvar"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
<div class="mb-2"><label class="form-label">Nome</label><input class="form-control" name="nome" value="<?= e($edit['nome'] ?? '') ?>" required></div>
<div class="row g-2"><div class="col-6"><label class="form-label">CPF/CNPJ</label><input class="form-control" name="documento" value="<?= e($edit['documento'] ?? '') ?>"></div><div class="col-6"><label class="form-label">Tipo</label><select class="form-select" name="tipo"><option value="consumidor">Consumidor</option><option value="bar" <?= ($edit['tipo'] ?? '')==='bar'?'selected':'' ?>>Bar</option><option value="mercado" <?= ($edit['tipo'] ?? '')==='mercado'?'selected':'' ?>>Mercado</option><option value="restaurante" <?= ($edit['tipo'] ?? '')==='restaurante'?'selected':'' ?>>Restaurante</option><option value="evento" <?= ($edit['tipo'] ?? '')==='evento'?'selected':'' ?>>Evento</option></select></div></div>
<div class="row g-2 mt-1"><div class="col-6"><label class="form-label">Telefone</label><input class="form-control" name="telefone" value="<?= e($edit['telefone'] ?? '') ?>"></div><div class="col-6"><label class="form-label">WhatsApp</label><input class="form-control" name="whatsapp" value="<?= e($edit['whatsapp'] ?? '') ?>"></div></div>
<div class="mb-2 mt-2"><label class="form-label">Endereço</label><input class="form-control" name="endereco" value="<?= e($edit['endereco'] ?? '') ?>"></div>
<div class="row g-2"><div class="col-6"><label class="form-label">Bairro</label><input class="form-control" name="bairro" value="<?= e($edit['bairro'] ?? '') ?>"></div><div class="col-6"><label class="form-label">Referência</label><input class="form-control" name="referencia" value="<?= e($edit['referencia'] ?? '') ?>"></div></div>
<div class="row g-2 mt-1"><div class="col-6"><label class="form-label">Limite crédito</label><input class="form-control" name="limite_credito" value="<?= e((string)($edit['limite_credito'] ?? '0.00')) ?>"></div><div class="col-6"><label class="form-label">Tabela</label><select class="form-select" name="tabela_preco"><option value="varejo">Varejo</option><option value="atacado" <?= ($edit['tabela_preco'] ?? '')==='atacado'?'selected':'' ?>>Atacado</option></select></div></div>
<div class="mb-2 mt-2"><label class="form-label">Observações</label><textarea class="form-control" name="observacoes" rows="2"><?= e($edit['observacoes'] ?? '') ?></textarea></div>
<div class="d-flex gap-3 my-3"><label class="form-check"><input class="form-check-input" type="checkbox" name="permite_fiado" <?= !empty($edit['permite_fiado'])?'checked':'' ?>> Permite fiado</label><label class="form-check"><input class="form-check-input" type="checkbox" name="ativo" <?= !isset($edit['ativo']) || (int)$edit['ativo']===1?'checked':'' ?>> Ativo</label></div>
<button class="btn btn-brand w-100">Salvar cliente</button><?php if($edit): ?><a class="btn btn-soft w-100 mt-2" href="<?= url('clientes.php') ?>">Cancelar</a><?php endif; ?>
</form></div></div></div>
<div class="col-lg-8"><div class="cardx"><div class="cardx-header"><strong>Lista de clientes</strong><form class="d-flex gap-2" method="get"><input class="form-control form-control-sm" name="q" placeholder="Buscar" value="<?= e($q) ?>"><button class="btn btn-sm btn-soft">Filtrar</button></form></div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Cliente</th><th>Contato</th><th>Fiado</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach($clientes as $c): ?><tr><td><strong><?= e($c['nome']) ?></strong><br><span class="mini-muted"><?= e($c['bairro']) ?> <?= $c['referencia']?'· '.e($c['referencia']):'' ?></span></td><td><?= e($c['whatsapp'] ?: $c['telefone']) ?><br><span class="mini-muted"><?= e($c['tipo']) ?></span></td><td><strong><?= money($c['saldo_aberto']) ?></strong><br><span class="mini-muted">limite <?= money($c['limite_credito']) ?></span></td><td><?= (int)$c['ativo']?'<span class="badge text-bg-success">ATIVO</span>':'<span class="badge text-bg-secondary">INATIVO</span>' ?></td><td class="text-end"><a class="btn btn-sm btn-soft" href="<?= url('clientes.php?edit='.(int)$c['id']) ?>">Editar</a></td></tr><?php endforeach; if(!$clientes): ?><tr><td colspan="5" class="text-center text-muted py-4">Nenhum cliente encontrado.</td></tr><?php endif; ?>
</tbody></table></div></div></div>
</div>
<?php layout_end(); ?>
