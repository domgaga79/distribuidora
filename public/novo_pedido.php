<?php
require_once __DIR__ . '/../includes/layout.php';
require_once __DIR__ . '/../includes/order_service.php';
require_role(['admin','caixa','vendedor']);

$pdo = db();
if (method_post()) {
    verify_csrf();
    try {
        $pedidoId = create_order($_POST, (int)user()['id']);
        flash('success', 'Pedido #' . $pedidoId . ' salvo com sucesso.');
        redirect('pedido_ver.php?id=' . $pedidoId);
    } catch (Throwable $e) {
        flash('error', $e->getMessage());
    }
}
$clientes = $pdo->query('SELECT id,nome,tabela_preco,permite_fiado,limite_credito FROM clientes WHERE ativo=1 ORDER BY nome')->fetchAll();
$produtos = $pdo->query('SELECT id,nome,preco_venda,preco_atacado,preco_custo,estoque_atual,unidade,categoria FROM produtos WHERE ativo=1 ORDER BY nome')->fetchAll();
layout_start('Novo pedido');
page_header('Novo pedido', 'Venda rápida com baixa automática de estoque e integração com caixa/fiado.');
?>
<form method="post" id="pedidoForm" class="cardx">
    <?= csrf_field() ?>
    <div class="cardx-body">
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Cliente</label><select class="form-select" name="cliente_id" id="clienteSelect"><option value="">Balcão / consumidor não identificado</option><?php foreach($clientes as $c): ?><option value="<?= (int)$c['id'] ?>" data-tabela="<?= e($c['tabela_preco']) ?>" data-fiado="<?= (int)$c['permite_fiado'] ?>"><?= e($c['nome']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3"><label class="form-label">Nome avulso</label><input class="form-control" name="cliente_nome_snapshot" placeholder="Opcional"></div>
            <div class="col-md-2"><label class="form-label">Tabela</label><select class="form-select" name="tipo_preco" id="tipoPreco"><option value="varejo">Varejo</option><option value="atacado">Atacado</option><option value="auto">Auto cliente</option></select></div>
            <div class="col-md-3"><label class="form-label">Pagamento</label><select class="form-select" name="forma_pagamento" id="formaPagamento"><option value="dinheiro">Dinheiro</option><option value="pix">Pix</option><option value="cartao_debito">Cartão débito</option><option value="cartao_credito">Cartão crédito</option><option value="misto">Misto</option><option value="fiado">Fiado</option></select></div>
        </div>
        <div class="row g-3 mt-1" id="fiadoRow" style="display:none"><div class="col-md-3"><label class="form-label">Vencimento do fiado</label><input class="form-control" type="date" name="vencimento" value="<?= date('Y-m-d', strtotime('+7 days')) ?>"></div></div>
        <hr>
        <div class="d-flex justify-content-between align-items-center mb-2"><h2 class="section-title">Itens do pedido</h2><button type="button" class="btn btn-soft btn-sm" id="addItem">+ Adicionar item</button></div>
        <div id="itens"></div>
        <div class="row g-3 mt-2">
            <div class="col-md-3"><label class="form-label">Taxa entrega</label><input class="form-control money-field" name="taxa_entrega" id="taxaEntrega" value="0,00"></div>
            <div class="col-md-3"><label class="form-label">Desconto</label><input class="form-control money-field" name="desconto" id="desconto" value="0,00"></div>
            <div class="col-md-6"><label class="form-label">Observações</label><input class="form-control" name="observacoes" placeholder="Ex: entregar no fundo, levar troco..."></div>
        </div>
    </div>
    <div class="cardx-header bg-light">
        <div><span class="mini-muted">Total do pedido</span><strong class="d-block fs-4" id="totalPedido">R$ 0,00</strong></div>
        <button class="btn btn-brand px-4">Salvar pedido</button>
    </div>
</form>

<template id="itemTpl"><div class="item-row"><div><label class="form-label">Produto</label><select class="form-select produto" name="produto_id[]"><option value="">Selecione</option></select></div><div><label class="form-label">Qtd</label><input class="form-control qtd" name="quantidade[]" value="1" inputmode="decimal"></div><div><label class="form-label">Preço</label><input class="form-control preco" name="preco_unitario[]" inputmode="decimal"></div><div><button type="button" class="btn btn-outline-danger w-100 removeItem">×</button></div></div></template>
<script>
function parseMoney(value){ if(typeof value==='number') return value; value=String(value||'').replace(/R\$|\s/g,'').replace(/\./g,'').replace(',', '.'); return Number(value||0); }
function brMoney(value){ return (Number(value||0)).toLocaleString('pt-BR',{style:'currency',currency:'BRL'}); }
const produtos = <?= json_encode($produtos, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>;
const itens = document.getElementById('itens');
const tpl = document.getElementById('itemTpl');
const tipoPreco = document.getElementById('tipoPreco');
function optionProduto(p){return `<option value="${p.id}" data-venda="${p.preco_venda}" data-atacado="${p.preco_atacado}" data-estoque="${p.estoque_atual}">${p.nome} · ${Number(p.estoque_atual).toLocaleString('pt-BR')} ${p.unidade}</option>`}
function addItem(){ const node = tpl.content.cloneNode(true); const select = node.querySelector('.produto'); select.innerHTML = '<option value="">Selecione</option>' + produtos.map(optionProduto).join(''); itens.appendChild(node); recalc(); }
function currentPrice(opt){ if(!opt) return 0; const tab=tipoPreco.value; if(tab==='atacado' && Number(opt.dataset.atacado)>0) return Number(opt.dataset.atacado); return Number(opt.dataset.venda || 0); }
function recalc(){ let total=0; itens.querySelectorAll('.item-row').forEach(row=>{ const sel=row.querySelector('.produto'); const opt=sel.selectedOptions[0]; const qtd=parseMoney(row.querySelector('.qtd').value); const precoEl=row.querySelector('.preco'); if(!precoEl.value && opt && opt.value) precoEl.value = currentPrice(opt).toFixed(2); const preco=parseMoney(precoEl.value); total += qtd*preco; }); total += parseMoney(document.getElementById('taxaEntrega').value); total -= parseMoney(document.getElementById('desconto').value); document.getElementById('totalPedido').textContent = brMoney(Math.max(0,total)); }
document.getElementById('addItem').addEventListener('click', addItem);
itens.addEventListener('change', ev=>{ if(ev.target.classList.contains('produto')){ const row=ev.target.closest('.item-row'); const opt=ev.target.selectedOptions[0]; row.querySelector('.preco').value = currentPrice(opt).toFixed(2); } recalc(); });
itens.addEventListener('input', recalc); itens.addEventListener('click', ev=>{ if(ev.target.classList.contains('removeItem')){ ev.target.closest('.item-row').remove(); recalc(); }});
document.getElementById('taxaEntrega').addEventListener('input', recalc); document.getElementById('desconto').addEventListener('input', recalc); tipoPreco.addEventListener('change', ()=>{ itens.querySelectorAll('.preco').forEach(i=>i.value=''); recalc(); });
document.getElementById('formaPagamento').addEventListener('change', ev=>{ document.getElementById('fiadoRow').style.display = ev.target.value==='fiado' ? '' : 'none'; });
addItem();
</script>
<?php layout_end(); ?>
