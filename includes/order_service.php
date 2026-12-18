<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

function create_order(array $input, int $usuarioId): int
{
    $pdo = db();
    $clienteId = (int)($input['cliente_id'] ?? 0);
    $clienteNomeSnapshot = trim($input['cliente_nome_snapshot'] ?? 'Balcão');
    $forma = trim($input['forma_pagamento'] ?? 'dinheiro');
    $tipoPreco = trim($input['tipo_preco'] ?? 'varejo');
    $taxaEntrega = decimal_br_to_float($input['taxa_entrega'] ?? 0);
    $desconto = decimal_br_to_float($input['desconto'] ?? 0);
    $observacoes = trim($input['observacoes'] ?? '');
    $produtoIds = $input['produto_id'] ?? [];
    $quantidades = $input['quantidade'] ?? [];
    $precos = $input['preco_unitario'] ?? [];

    if (!is_array($produtoIds) || count($produtoIds) === 0) {
        throw new RuntimeException('Adicione pelo menos um produto ao pedido.');
    }
    if ($forma !== 'fiado' && !current_open_cash()) {
        throw new RuntimeException('Abra o caixa antes de registrar venda paga.');
    }

    $pdo->beginTransaction();
    try {
        $cliente = null;
        if ($clienteId > 0) {
            $stmt = $pdo->prepare('SELECT * FROM clientes WHERE id=?');
            $stmt->execute([$clienteId]);
            $cliente = $stmt->fetch();
            if (!$cliente) { throw new RuntimeException('Cliente não encontrado.'); }
            $clienteNomeSnapshot = $cliente['nome'];
            if ($tipoPreco === 'auto') { $tipoPreco = $cliente['tabela_preco'] ?: 'varejo'; }
        }
        if ($tipoPreco === 'auto') { $tipoPreco = 'varejo'; }

        $itens = [];
        $subtotal = 0.0;
        foreach ($produtoIds as $i => $pidRaw) {
            $pid = (int)$pidRaw;
            $qtd = decimal_br_to_float((string)($quantidades[$i] ?? 0));
            if ($pid <= 0 || $qtd <= 0) { continue; }
            $stmt = $pdo->prepare('SELECT * FROM produtos WHERE id=? AND ativo=1 FOR UPDATE');
            $stmt->execute([$pid]);
            $produto = $stmt->fetch();
            if (!$produto) { throw new RuntimeException('Produto inválido no pedido.'); }
            $preco = isset($precos[$i]) && trim((string)$precos[$i]) !== '' ? decimal_br_to_float((string)$precos[$i]) : (float)($tipoPreco === 'atacado' && (float)$produto['preco_atacado'] > 0 ? $produto['preco_atacado'] : $produto['preco_venda']);
            $totalItem = $qtd * $preco;
            $subtotal += $totalItem;
            $itens[] = [$produto, $qtd, $preco, $totalItem];
        }
        if (!$itens) { throw new RuntimeException('Adicione produtos válidos ao pedido.'); }
        $total = max(0, $subtotal + $taxaEntrega - $desconto);

        $stmt = $pdo->prepare('INSERT INTO pedidos (cliente_id, cliente_nome_snapshot, usuario_id, status, forma_pagamento, tipo_preco, subtotal, desconto, taxa_entrega, total, observacoes) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([$clienteId ?: null, $clienteNomeSnapshot ?: 'Balcão', $usuarioId, 'pendente', $forma, $tipoPreco, $subtotal, $desconto, $taxaEntrega, $total, $observacoes]);
        $pedidoId = (int)$pdo->lastInsertId();

        foreach ($itens as [$produto, $qtd, $preco, $totalItem]) {
            $pdo->prepare('INSERT INTO pedido_itens (pedido_id, produto_id, produto_nome_snapshot, quantidade, preco_unitario, custo_unitario, total) VALUES (?,?,?,?,?,?,?)')
                ->execute([$pedidoId, (int)$produto['id'], $produto['nome'], $qtd, $preco, (float)$produto['preco_custo'], $totalItem]);
            $pdo->prepare('UPDATE produtos SET estoque_atual = estoque_atual - ?, atualizado_em=NOW() WHERE id=?')->execute([$qtd, (int)$produto['id']]);
            $pdo->prepare('INSERT INTO estoque_movimentacoes (produto_id, usuario_id, tipo, quantidade, saldo_anterior, saldo_posterior, referencia_tipo, referencia_id, observacao) VALUES (?,?,?,?,?,?,?,?,?)')
                ->execute([(int)$produto['id'], $usuarioId, 'saida_venda', -$qtd, (float)$produto['estoque_atual'], (float)$produto['estoque_atual'] - $qtd, 'pedido', $pedidoId, 'Saída automática por venda']);
        }

        if ($forma === 'fiado') {
            if (!$clienteId) { throw new RuntimeException('Venda fiada exige cliente cadastrado.'); }
            if ($cliente && !(int)$cliente['permite_fiado']) { throw new RuntimeException('Cliente não está liberado para fiado.'); }
            $pdo->prepare('INSERT INTO contas_receber (pedido_id, cliente_id, valor_original, valor_aberto, status, vencimento, observacoes) VALUES (?,?,?,?,?,?,?)')
                ->execute([$pedidoId, $clienteId, $total, $total, 'aberta', $input['vencimento'] ?: date('Y-m-d', strtotime('+7 days')), 'Gerado pelo pedido #' . $pedidoId]);
        } else {
            $cash = current_open_cash();
            if ($cash) {
                $pdo->prepare('INSERT INTO caixa_movimentacoes (caixa_id, pedido_id, usuario_id, tipo, forma_pagamento, valor, descricao) VALUES (?,?,?,?,?,?,?)')
                    ->execute([(int)$cash['id'], $pedidoId, $usuarioId, 'venda', $forma, $total, 'Venda pedido #' . $pedidoId]);
            }
        }

        $pdo->commit();
        log_action('pedido_criado', 'pedidos', $pedidoId);
        return $pedidoId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function cancel_order(int $pedidoId, int $usuarioId): void
{
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT * FROM pedidos WHERE id=? FOR UPDATE');
        $stmt->execute([$pedidoId]);
        $pedido = $stmt->fetch();
        if (!$pedido) { throw new RuntimeException('Pedido não encontrado.'); }
        if ($pedido['status'] === 'cancelado') { $pdo->commit(); return; }
        $itens = fetch_options('SELECT pi.*, p.estoque_atual FROM pedido_itens pi JOIN produtos p ON p.id=pi.produto_id WHERE pi.pedido_id=?', [$pedidoId]);
        foreach ($itens as $item) {
            $saldoAnterior = (float)$item['estoque_atual'];
            $qtd = (float)$item['quantidade'];
            $pdo->prepare('UPDATE produtos SET estoque_atual = estoque_atual + ?, atualizado_em=NOW() WHERE id=?')->execute([$qtd, (int)$item['produto_id']]);
            $pdo->prepare('INSERT INTO estoque_movimentacoes (produto_id, usuario_id, tipo, quantidade, saldo_anterior, saldo_posterior, referencia_tipo, referencia_id, observacao) VALUES (?,?,?,?,?,?,?,?,?)')
                ->execute([(int)$item['produto_id'], $usuarioId, 'devolucao_cancelamento', $qtd, $saldoAnterior, $saldoAnterior + $qtd, 'pedido', $pedidoId, 'Estorno por cancelamento']);
        }
        $pdo->prepare("UPDATE pedidos SET status='cancelado', atualizado_em=NOW() WHERE id=?")->execute([$pedidoId]);
        $pdo->prepare("UPDATE contas_receber SET status='cancelada', valor_aberto=0, atualizado_em=NOW() WHERE pedido_id=? AND status IN ('aberta','parcial')")->execute([$pedidoId]);
        $pdo->commit();
        log_action('pedido_cancelado', 'pedidos', $pedidoId);
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}
