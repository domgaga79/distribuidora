-- Dados totalmente ficticios. Somente banco descartavel de CI.
INSERT INTO clientes(nome,tipo,tabela_preco) VALUES ('Mercado Demo','comercio','atacado'),('Cliente Demo A','consumidor','varejo');
INSERT INTO produtos(nome,categoria,unidade,preco_custo,preco_venda,preco_atacado,estoque_atual,estoque_minimo) VALUES ('Agua mineral 500 ml','Bebidas','un',1.25,2.50,2.10,120,20),('Suco de uva 1 L','Bebidas','un',7,12,10,30,5),('Refrigerante 2 L','Bebidas','un',5,8.50,7.50,48,10);

SET @c=(SELECT MIN(id) FROM clientes);
SET @c2=(SELECT MAX(id) FROM clientes);
INSERT INTO pedidos (cliente_id,status,forma_pagamento,subtotal,total) VALUES (@c,'saiu_para_entrega','pix',145.50,145.50),(@c2,'pendente','dinheiro',75,75);
SET @p=(SELECT MIN(id) FROM pedidos);
INSERT INTO entregas (pedido_id,entregador,veiculo,rota,status,saida_em) VALUES (@p,'Entregador Demo','Veiculo Demo','Rota Centro Demo','em_rota',NOW());
