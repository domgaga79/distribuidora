<?php
require_once __DIR__ . '/_bootstrap.php';
$q=trim($_GET['q']??'');$params=[];$where='ativo=1';if($q!==''){$where.=' AND (nome LIKE ? OR telefone LIKE ? OR whatsapp LIKE ?)';$like="%$q%";$params=[$like,$like,$like];}$s=db()->prepare("SELECT id,nome,whatsapp,bairro,tabela_preco,permite_fiado,limite_credito FROM clientes WHERE $where ORDER BY nome LIMIT 50");$s->execute($params);json_out(['ok'=>true,'clientes'=>$s->fetchAll()]);
