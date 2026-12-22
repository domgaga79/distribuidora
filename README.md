# Distribuidora Express

[![PHP 8.4 — sintaxe](https://github.com/domgaga79/distribuidora/actions/workflows/php-lint.yml/badge.svg)](https://github.com/domgaga79/distribuidora/actions/workflows/php-lint.yml)

**Site do projeto:** [distribuidora.bacuridigital.com](https://distribuidora.bacuridigital.com) · [Catálogo Bacuri Digital](https://github.com/domgaga79/bacuri-sistemas)

> **Escopo deste repositório:** importação inicial parcial do código-fonte. A estrutura SQL foi extraída sem dados de produção; credenciais, dados pessoais e dependências adicionais não acompanham a publicação. A instalação completa ainda precisa ser validada.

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

## Instalação no ambiente de teste

[Guia detalhado de instalação e homologação](docs/INSTALACAO.md) (banco vazio, configuração local, administrador fictício e checklist).

1. Prepare um ambiente PHP e MySQL/MariaDB compatível com os requisitos do projeto.
2. Crie um banco vazio exclusivamente para teste e revise [database/schema.sql](database/schema.sql) antes de importá-lo. O arquivo contém estrutura selecionada; ajustes e dados iniciais podem ser necessários.
3. Copie `includes/config.example.php` para `includes/config.php` e configure as credenciais localmente. Não comite o arquivo de configuração real.
4. Configure a raiz pública conforme a estrutura da aplicação e valide autenticação, permissões e os módulos antes de qualquer implantação.
5. Crie os usuários iniciais por um procedimento administrativo seguro; não reutilize credenciais de demonstração.

## Acesso inicial

A importação não inclui contas pré-configuradas nem dados iniciais de produção. Crie usuários autorizados no ambiente de teste e defina senhas próprias.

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
database/schema.sql
```

## Validação automatizada

O GitHub Actions verifica a sintaxe dos arquivos PHP versionados com PHP 8.4. Essa checagem não executa a aplicação, não acessa banco de dados e não realiza deploy. A instalação e os fluxos de negócio precisam de homologação separada.

O [workflow de schema MariaDB](https://github.com/domgaga79/distribuidora/actions/workflows/schema-check.yml) verifica a importação das 19 tabelas em banco descartável, sem dados reais, além da ausência de contas iniciais. Consulte o status da execução antes de considerar a estrutura validada.

O [workflow de autenticação HTTP](https://github.com/domgaga79/distribuidora/actions/workflows/auth-check.yml) verifica login, CSRF, usuário inativo, renovação de sessão, painel e logout em PHP e MariaDB descartáveis. Não realiza deploy nem substitui a homologação dos módulos.

## Acesso fácil à demonstração

No ambiente de teste isolado, defina a variável `BACURI_DEMO=1` para exibir e preencher automaticamente o acesso de exemplo. O usuário deve existir no banco de demonstração; essa opção não cria contas nem muda senhas. Os dados de exemplo não devem ser usados em produção. Sem a variável, os campos ficam vazios.

O workflow de autenticação permite gerar novas capturas pela opção **Run workflow**, usando um banco descartável e uma conta fictícia.

## Telas do sistema

Capturas reais geradas em homologação isolada, com registros inteiramente fictícios. O login de demonstração é preenchido automaticamente somente quando o modo de teste está habilitado.

### Painel principal

![Painel principal — distribuidora](docs/screenshots/dashboard.jpg)

### Cadastro e gestão de clientes

![Cadastro e gestão de clientes — distribuidora](docs/screenshots/clientes.jpg)

### Produtos e estoque

![Produtos e estoque — distribuidora](docs/screenshots/produtos.jpg)

### Gestão de pedidos

![Gestão de pedidos — distribuidora](docs/screenshots/pedidos.jpg)

### Controle de entregas

![Controle de entregas — distribuidora](docs/screenshots/entregas.jpg)

### Acesso de demonstração

![Acesso de demonstração — distribuidora](docs/screenshots/login.jpg)

[Execução que gerou as capturas](https://github.com/domgaga79/distribuidora/actions/runs/50483243915).

[Execução das telas operacionais](https://github.com/domgaga79/distribuidora/actions/runs/50484017177).


<!-- BACURI-COPYRIGHT-BEGIN -->

## Direitos autorais e licenciamento

**Copyright (c) 2026 Bacuri Digital - Iuri Abreu Garcia.**

Todos os direitos reservados sobre o codigo
proprietario de titularidade de seus autores.

O uso comercial do codigo proprietario depende
de autorizacao expressa ou licenciamento.

Consulte [Direitos autorais](COPYRIGHT.md).

Licencas de terceiros e direitos anteriormente
concedidos permanecem respeitados.

**Contratacao e demonstracoes:**
https://bacuridigital.com

<!-- BACURI-COPYRIGHT-END -->
