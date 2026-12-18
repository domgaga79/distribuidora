<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/order_service.php';
require_role(['admin','caixa','estoque','vendedor','entregador']);
$pdo = db();
if (method_post()) {
    verify_csrf();
    $id=(int)($_POST['id']??0); $acao=$_POST['acao']??'';
    try {
        if($acao==='status') { $status=$_POST['status']??'pendente'; $permitidos=['pendente','separando','saiu_para_entrega','entregue','pago']; if(in_array($status,$permitidos,true)){$pdo->prepare('UPDATE pedidos SET status=?, atualizado_em=NOW() WHERE id=? AND status<>"cancelado"')->execute([$status,$id]); flash('success','Status atualizado.');} }
        if($acao==='cancelar') { cancel_order($id,(int)user()['id']); flash('success','Pedido cancelado e estoque estornado.'); }
    } catch(Throwable $e) { flash('error',$e->getMessage()); }
    redirect('pedidos.php');
}
$status=trim($_GET['status']??''); $q=trim($_GET['q']??''); $params=[]; $where='1=1';
if($status!==''){$where.=' AND p.status=?';$params[]=$status;} if($q!==''){$where.=' AND (p.id=? OR c.nome LIKE ? OR p.cliente_nome_snapshot LIKE ?)';$params[]=(int)$q;$like="%$q%";$params[]=$like;$params[]=$like;}
$sql="SELECT p.*, c.nome cliente_nome FROM pedidos p LEFT JOIN clientes c ON c.id=p.cliente_id WHERE $where ORDER BY p.id DESC LIMIT 250"; $s=$pdo->prepare($sql);$s->execute($params);$pedidos=$s->fetchAll();
layout_start('Pedidos'); page_header('Pedidos','Acompanhe pedidos pendentes, separação, entrega, pagamento e cancelamentos.', '<a class="btn btn-brand" href="'.url('novo_pedido.php').'">+ Novo pedido</a>');
?>
<div class="cardx"><div class="cardx-header"><strong>Lista de pedidos</strong><form class="d-flex gap-2 flex-wrap" method="get"><select class="form-select form-select-sm" name="status" style="width:auto"><option value="">Todos</option><?php foreach(['pendente','separando','saiu_para_entrega','entregue','pago','cancelado'] as $st):?><option value="<?= e($st) ?>" <?= $status===$st?'selected':'' ?>><?= e(str_replace('_',' ',$st)) ?></option><?php endforeach;?></select><input class="form-control form-control-sm" name="q" value="<?= e($q) ?>" placeholder="Pedido ou cliente"><button class="btn btn-sm btn-soft">Filtrar</button></form></div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>#</th><th>Cliente</th><th>Status</th><th>Pagamento</th><th>Total</th><th>Data</th><th></th></tr></thead><tbody>
<?php foreach($pedidos as $p): ?><tr><td><a href="<?= url('pedido_ver.php?id='.(int)$p['id']) ?>">#<?= (int)$p['id'] ?></a></td><td><strong><?= e($p['cliente_nome'] ?: $p['cliente_nome_snapshot'] ?: 'Balcão') ?></strong><br><span class="mini-muted"><?= e($p['observacoes']) ?></span></td><td><?= status_badge($p['status']) ?></td><td><?= e(str_replace('_',' ',$p['forma_pagamento'])) ?></td><td><?= money($p['total']) ?></td><td><?= date('d/m/Y H:i',strtotime($p['criado_em'])) ?></td><td class="text-end nowrap"><a class="btn btn-sm btn-soft" href="<?= url('imprimir_pedido.php?id='.(int)$p['id']) ?>" target="_blank">Imprimir</a><form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="acao" value="status"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><select class="form-select form-select-sm d-inline-block" name="status" style="width:138px"><option value="pendente">Pendente</option><option value="separando">Separando</option><option value="saiu_para_entrega">Saiu entrega</option><option value="entregue">Entregue</option><option value="pago">Pago</option></select><button class="btn btn-sm btn-outline-primary">OK</button></form><?php if($p['status']!=='cancelado'):?><form method="post" class="d-inline" data-confirm="Cancelar pedido #<?= (int)$p['id'] ?> e estornar estoque?"><?= csrf_field() ?><input type="hidden" name="acao" value="cancelar"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn btn-sm btn-outline-danger">Cancelar</button></form><?php endif;?></td></tr><?php endforeach; if(!$pedidos):?><tr><td colspan="7" class="text-center text-muted py-4">Nenhum pedido encontrado.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php layout_end(); ?>
