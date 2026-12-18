CREATE TABLE configuracoes (
  chave VARCHAR(80) PRIMARY KEY,
  valor TEXT NULL,
  atualizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(140) NOT NULL,
  email VARCHAR(180) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  role ENUM('admin','caixa','estoque','entregador','vendedor','financeiro') NOT NULL DEFAULT 'vendedor',
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE clientes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(180) NOT NULL,
  documento VARCHAR(40) NULL,
  telefone VARCHAR(40) NULL,
  whatsapp VARCHAR(40) NULL,
  endereco VARCHAR(255) NULL,
  bairro VARCHAR(120) NULL,
  referencia VARCHAR(180) NULL,
  tipo VARCHAR(40) NOT NULL DEFAULT 'consumidor',
  limite_credito DECIMAL(12,2) NOT NULL DEFAULT 0,
  permite_fiado TINYINT(1) NOT NULL DEFAULT 0,
  tabela_preco ENUM('varejo','atacado') NOT NULL DEFAULT 'varejo',
  observacoes TEXT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_clientes_nome (nome),
  INDEX idx_clientes_whatsapp (whatsapp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE fornecedores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(180) NOT NULL,
  documento VARCHAR(40) NULL,
  telefone VARCHAR(40) NULL,
  whatsapp VARCHAR(40) NULL,
  vendedor VARCHAR(140) NULL,
  endereco VARCHAR(255) NULL,
  observacoes TEXT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(190) NOT NULL,
  categoria VARCHAR(90) NULL,
  marca VARCHAR(90) NULL,
  unidade VARCHAR(40) NOT NULL DEFAULT 'un',
  codigo_barras VARCHAR(80) NULL,
  preco_custo DECIMAL(12,2) NOT NULL DEFAULT 0,
  preco_venda DECIMAL(12,2) NOT NULL DEFAULT 0,
  preco_atacado DECIMAL(12,2) NOT NULL DEFAULT 0,
  estoque_atual DECIMAL(12,3) NOT NULL DEFAULT 0,
  estoque_minimo DECIMAL(12,3) NOT NULL DEFAULT 0,
  retornavel TINYINT(1) NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_produtos_nome (nome),
  INDEX idx_produtos_categoria (categoria),
  INDEX idx_produtos_codigo (codigo_barras)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NULL,
  cliente_nome_snapshot VARCHAR(180) NULL,
  usuario_id INT NULL,
  status ENUM('rascunho','pendente','separando','saiu_para_entrega','entregue','pago','cancelado') NOT NULL DEFAULT 'pendente',
  forma_pagamento ENUM('dinheiro','pix','cartao_credito','cartao_debito','fiado','misto') NOT NULL DEFAULT 'dinheiro',
  tipo_preco ENUM('varejo','atacado') NOT NULL DEFAULT 'varejo',
  subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
  desconto DECIMAL(12,2) NOT NULL DEFAULT 0,
  taxa_entrega DECIMAL(12,2) NOT NULL DEFAULT 0,
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  observacoes TEXT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_pedidos_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
  CONSTRAINT fk_pedidos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_pedidos_status (status),
  INDEX idx_pedidos_criado (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pedido_itens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  produto_id INT NOT NULL,
  produto_nome_snapshot VARCHAR(190) NOT NULL,
  quantidade DECIMAL(12,3) NOT NULL,
  preco_unitario DECIMAL(12,2) NOT NULL,
  custo_unitario DECIMAL(12,2) NOT NULL DEFAULT 0,
  total DECIMAL(12,2) NOT NULL,
  CONSTRAINT fk_item_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  CONSTRAINT fk_item_produto FOREIGN KEY (produto_id) REFERENCES produtos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE estoque_movimentacoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  produto_id INT NOT NULL,
  usuario_id INT NULL,
  tipo VARCHAR(60) NOT NULL,
  quantidade DECIMAL(12,3) NOT NULL,
  saldo_anterior DECIMAL(12,3) NOT NULL,
  saldo_posterior DECIMAL(12,3) NOT NULL,
  referencia_tipo VARCHAR(60) NULL,
  referencia_id INT NULL,
  observacao TEXT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_est_produto FOREIGN KEY (produto_id) REFERENCES produtos(id),
  CONSTRAINT fk_est_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_est_produto (produto_id),
  INDEX idx_est_criado (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE compras (
  id INT AUTO_INCREMENT PRIMARY KEY,
  fornecedor_id INT NULL,
  usuario_id INT NULL,
  data_compra DATE NOT NULL,
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  forma_pagamento VARCHAR(40) NULL,
  status ENUM('paga','pendente','cancelada') NOT NULL DEFAULT 'paga',
  observacoes TEXT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_compras_fornecedor FOREIGN KEY (fornecedor_id) REFERENCES fornecedores(id) ON DELETE SET NULL,
  CONSTRAINT fk_compras_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE compra_itens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  compra_id INT NOT NULL,
  produto_id INT NOT NULL,
  quantidade DECIMAL(12,3) NOT NULL,
  custo_unitario DECIMAL(12,2) NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  CONSTRAINT fk_ci_compra FOREIGN KEY (compra_id) REFERENCES compras(id) ON DELETE CASCADE,
  CONSTRAINT fk_ci_produto FOREIGN KEY (produto_id) REFERENCES produtos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE caixas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_abertura_id INT NULL,
  usuario_fechamento_id INT NULL,
  valor_abertura DECIMAL(12,2) NOT NULL DEFAULT 0,
  valor_previsto DECIMAL(12,2) NOT NULL DEFAULT 0,
  valor_fechamento DECIMAL(12,2) NOT NULL DEFAULT 0,
  diferenca DECIMAL(12,2) NOT NULL DEFAULT 0,
  status ENUM('aberto','fechado') NOT NULL DEFAULT 'aberto',
  observacoes TEXT NULL,
  aberto_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  fechado_em TIMESTAMP NULL DEFAULT NULL,
  CONSTRAINT fk_caixa_abertura FOREIGN KEY (usuario_abertura_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  CONSTRAINT fk_caixa_fechamento FOREIGN KEY (usuario_fechamento_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_caixas_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE caixa_movimentacoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  caixa_id INT NOT NULL,
  pedido_id INT NULL,
  usuario_id INT NULL,
  tipo ENUM('venda','recebimento_fiado','suprimento','sangria','despesa','cancelamento') NOT NULL,
  forma_pagamento VARCHAR(40) NOT NULL DEFAULT 'dinheiro',
  valor DECIMAL(12,2) NOT NULL,
  descricao VARCHAR(255) NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_cm_caixa FOREIGN KEY (caixa_id) REFERENCES caixas(id) ON DELETE CASCADE,
  CONSTRAINT fk_cm_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE SET NULL,
  CONSTRAINT fk_cm_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_cm_caixa (caixa_id),
  INDEX idx_cm_criado (criado_em)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contas_receber (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NULL,
  cliente_id INT NOT NULL,
  valor_original DECIMAL(12,2) NOT NULL,
  valor_aberto DECIMAL(12,2) NOT NULL,
  status ENUM('aberta','parcial','quitada','cancelada') NOT NULL DEFAULT 'aberta',
  vencimento DATE NOT NULL,
  observacoes TEXT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_cr_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE SET NULL,
  CONSTRAINT fk_cr_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id),
  INDEX idx_cr_status (status),
  INDEX idx_cr_vencimento (vencimento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pagamentos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  conta_receber_id INT NOT NULL,
  caixa_id INT NULL,
  usuario_id INT NULL,
  forma_pagamento VARCHAR(40) NOT NULL,
  valor DECIMAL(12,2) NOT NULL,
  observacoes TEXT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_pg_conta FOREIGN KEY (conta_receber_id) REFERENCES contas_receber(id) ON DELETE CASCADE,
  CONSTRAINT fk_pg_caixa FOREIGN KEY (caixa_id) REFERENCES caixas(id) ON DELETE SET NULL,
  CONSTRAINT fk_pg_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE entregas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  entregador VARCHAR(140) NULL,
  veiculo VARCHAR(100) NULL,
  rota VARCHAR(160) NULL,
  status ENUM('aguardando','em_rota','entregue','retornou','cancelada') NOT NULL DEFAULT 'aguardando',
  observacoes TEXT NULL,
  saida_em TIMESTAMP NULL DEFAULT NULL,
  entregue_em TIMESTAMP NULL DEFAULT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  atualizado_em TIMESTAMP NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_entrega_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE vasilhames (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(140) NOT NULL,
  descricao VARCHAR(255) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE vasilhame_movimentacoes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_id INT NOT NULL,
  vasilhame_id INT NOT NULL,
  usuario_id INT NULL,
  tipo ENUM('emprestimo','devolucao','caucao','ajuste') NOT NULL,
  quantidade DECIMAL(12,3) NOT NULL,
  observacoes TEXT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_vm_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id),
  CONSTRAINT fk_vm_vasilhame FOREIGN KEY (vasilhame_id) REFERENCES vasilhames(id),
  CONSTRAINT fk_vm_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE despesas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categoria VARCHAR(100) NOT NULL,
  descricao VARCHAR(255) NULL,
  valor DECIMAL(12,2) NOT NULL,
  data_despesa DATE NOT NULL,
  forma_pagamento VARCHAR(40) NULL,
  usuario_id INT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_despesa_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
  INDEX idx_desp_data (data_despesa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NULL,
  acao VARCHAR(120) NOT NULL,
  alvo VARCHAR(80) NULL,
  alvo_id INT NULL,
  ip VARCHAR(60) NULL,
  user_agent VARCHAR(255) NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_logs_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

