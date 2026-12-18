<?php
require_once __DIR__ . '/_bootstrap.php';
$status=trim($_GET['status']??'');$params=[];$where='1=1';if($status!==''){$where.=' AND p.status=?';$params[]=$status;}$s=db()->prepare("SELECT p.id,p.status,p.forma_pagamento,p.total,p.criado_em,COALESCE(c.nome,p.cliente_nome_snapshot,'Balcão') cliente FROM pedidos p LEFT JOIN clientes c ON c.id=p.cliente_id WHERE $where ORDER BY p.id DESC LIMIT 100");$s->execute($params);json_out(['ok'=>true,'pedidos'=>$s->fetchAll()]);
