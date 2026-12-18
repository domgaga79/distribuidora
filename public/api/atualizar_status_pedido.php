<?php
require_once __DIR__ . '/_bootstrap.php';
$body=json_decode(file_get_contents('php://input'),true) ?: $_POST;$id=(int)($body['id']??0);$status=$body['status']??'';$permitidos=['pendente','separando','saiu_para_entrega','entregue','pago','cancelado'];if(!$id || !in_array($status,$permitidos,true)){json_out(['ok'=>false,'erro'=>'Dados inválidos'],422);}db()->prepare('UPDATE pedidos SET status=?, atualizado_em=NOW() WHERE id=?')->execute([$status,$id]);json_out(['ok'=>true]);
