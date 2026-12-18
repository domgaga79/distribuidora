<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../includes/order_service.php';
$body=json_decode(file_get_contents('php://input'),true);if(!is_array($body)){$body=$_POST;}try{$id=create_order($body,(int)user()['id']);json_out(['ok'=>true,'pedido_id'=>$id]);}catch(Throwable $e){json_out(['ok'=>false,'erro'=>$e->getMessage()],422);}
