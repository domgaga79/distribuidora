<?php
require_once __DIR__ . '/_bootstrap.php';
$q=trim($_GET['q']??'');$params=[];$where='ativo=1';if($q!==''){$where.=' AND (nome LIKE ? OR categoria LIKE ? OR marca LIKE ? OR codigo_barras LIKE ?)';$like="%$q%";$params=[$like,$like,$like,$like];}$s=db()->prepare("SELECT id,nome,categoria,marca,unidade,preco_venda,preco_atacado,estoque_atual FROM produtos WHERE $where ORDER BY nome LIMIT 50");$s->execute($params);json_out(['ok'=>true,'produtos'=>$s->fetchAll()]);
