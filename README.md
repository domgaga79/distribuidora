# Distribuidora Express

Sistema web completo para controle de distribuidora de bebidas em PHP + MySQL.

## Módulos incluídos

- Login com perfis de usuário
- Dashboard com indicadores
- Produtos com custo, venda, atacado e estoque mínimo
- Clientes com limite de crédito e liberação de fiado
- Fornecedores
- Pedidos/vendas com baixa automática de estoque
- Caixa com abertura, sangria, suprimento, fechamento e impressão 58mm
- Fiado / contas a receber com recebimento parcial
- Compras com entrada automática no estoque
- Estoque com entrada, perda e ajuste manual
- Entregas e rotas
- Vasilhames/retornáveis por cliente
- Despesas
- Relatórios financeiros e operacionais
- Endpoints JSON básicos em `public/api`

## Instalação

1. Crie o banco no MySQL/MariaDB ou importe diretamente o arquivo:

```sql
source database.sql;
```

2. Edite `includes/config.php` com os dados do banco:

```php
const DB_HOST = 'localhost';
const DB_NAME = 'bacuridi_distribuidora';
const DB_USER = 'seu_usuario';
const DB_PASS = 'sua_senha';
```

3. Envie os arquivos para o servidor. O ideal é apontar o domínio/subdomínio para a pasta `public`.

4. Acesse:

```text
/public/login.php
```

## Acesso inicial

```text
E-mail: admin@bacuridigital.com
Senha: 123456
```

Troque a senha após o primeiro acesso em **Usuários**.

## Observações de produção

- Altere `APP_SECRET` em `includes/config.php`.
- Se instalar em subpasta, configure `APP_BASE` em `includes/config.php`.
- O sistema usa Bootstrap via CDN. Para ambiente sem internet, baixe os arquivos do Bootstrap e ajuste o layout.
- A impressão de pedido e fechamento usa CSS para largura de bobina 58mm.

## Estrutura

```text
includes/
  auth.php
  config.php
  db.php
  functions.php
  layout.php
  order_service.php
public/
  assets/
  api/
  login.php
  dashboard.php
  produtos.php
  clientes.php
  fornecedores.php
  novo_pedido.php
  pedidos.php
  pedido_ver.php
  caixa.php
  fechar_caixa.php
  contas_receber.php
  estoque.php
  compras.php
  entregas.php
  vasilhames.php
  despesas.php
  relatorios.php
  usuarios.php
  configuracoes.php
database.sql
```
