# DOCUMENTACAO TECNICA DO PROJETO

## Sistema de Controle de Vendas

**Versao**: 1.1  
**Data**: 15 de maio de 2026  
**Status**: Funcional, com fluxo de vendas, estoque, parcelamento, baixa de parcelas, saldo devedor e PDF

---

## 1. Visao Geral

O Sistema de Controle de Vendas e uma aplicacao web desenvolvida em **Laravel 12** para gerenciar clientes, produtos, formas de pagamento, vendas, parcelas, estoque e comprovantes em PDF.

O sistema segue arquitetura MVC e centraliza o fluxo comercial:

- autenticacao de usuarios;
- cadastro de clientes;
- cadastro de produtos e estoque;
- cadastro de formas de pagamento;
- registro de vendas com multiplos itens;
- geracao automatica de parcelas;
- edicao de vendas com recalculo de estoque;
- baixa de parcelas;
- calculo automatico de saldo devedor;
- historico de vendas com filtros;
- exportacao da venda em PDF.

---

## 2. Stack Tecnologico

### Backend

- PHP 8.2+
- Laravel 12
- Eloquent ORM
- Blade

### Frontend

- Bootstrap 5
- JavaScript
- jQuery
- Select2
- DataTables

### Banco de Dados

- MySQL 8.0+

### Bibliotecas

- `barryvdh/laravel-dompdf`: geracao de PDF
- `yajra/laravel-datatables-oracle`: suporte a DataTables

---

## 3. Estrutura do Projeto

```text
vendas/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AuthController.php
│   │       ├── ClientController.php
│   │       ├── DashboardController.php
│   │       ├── InstallmentController.php
│   │       ├── PaymentMethodController.php
│   │       ├── ProductController.php
│   │       └── SaleController.php
│   └── Models/
│       ├── Client.php
│       ├── Installment.php
│       ├── PaymentMethod.php
│       ├── Product.php
│       ├── Sale.php
│       ├── SaleItem.php
│       └── User.php
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
├── resources/
│   └── views/
├── routes/
│   ├── console.php
│   └── web.php
├── storage/
├── composer.json
├── README.md
└── DOCUMENTACAO_TECNICA.md
```

---

## 4. Modelagem de Dados

### 4.1 users

Usuarios do sistema. Cada venda e vinculada automaticamente ao usuario autenticado.

Campos principais:

- `id`
- `name`
- `email`
- `password`
- `is_active`
- `remember_token`
- `created_at`
- `updated_at`

Relacionamentos:

- `sales()`: vendas realizadas pelo usuario.

---

### 4.2 clients

Clientes cadastrados. O cliente e opcional na venda.

Campos principais:

- `id`
- `name`
- `cpf_cnpj`
- `phone`
- `email`
- `address`
- `is_active`
- `created_at`
- `updated_at`

Relacionamentos:

- `sales()`: vendas vinculadas ao cliente.

Regra atual:

- Se um cliente possui vendas, ao tentar excluir ele e desativado em vez de removido fisicamente.

---

### 4.3 products

Produtos vendidos pelo sistema.

Campos principais:

- `id`
- `name`
- `description`
- `price`
- `quantity_stock`
- `is_active`
- `created_at`
- `updated_at`

Relacionamentos:

- `saleItems()`: itens de venda relacionados ao produto.

Regras atuais:

- O estoque diminui ao registrar venda concluida.
- O estoque e recalculado ao editar venda.
- O estoque retorna ao excluir venda concluida.
- Se um produto possui vendas, ao tentar excluir ele e desativado.

---

### 4.4 payment_methods

Formas de pagamento disponiveis.

Campos principais:

- `id`
- `name`
- `is_active`
- `created_at`
- `updated_at`

Regra atual:

- `name` e unico.
- Se uma forma de pagamento possui vendas, ao tentar excluir ela e desativada.

Seed inicial:

- Dinheiro
- Pix
- Cartao de Credito
- Cartao de Debito
- Boleto

---

### 4.5 sales

Tabela principal de vendas.

Campos principais:

- `id`
- `client_id`
- `seller_id`
- `payment_method_id`
- `total_value`
- `sale_date`
- `status`
- `created_at`
- `updated_at`

Status:

- `completed`: venda concluida
- `cancelled`: venda cancelada

Relacionamentos:

- `client()`
- `seller()`
- `paymentMethod()`
- `items()`
- `installments()`

Atributos calculados no model:

- `paid_amount`: soma das parcelas com status `paid`.
- `outstanding_balance`: soma das parcelas que ainda nao foram pagas. Para venda cancelada, retorna `0`.

---

### 4.6 sale_items

Itens vendidos dentro de uma venda.

Campos principais:

- `id`
- `sale_id`
- `product_id`
- `quantity`
- `unit_price`
- `subtotal`
- `created_at`
- `updated_at`

Relacionamentos:

- `sale()`
- `product()`

---

### 4.7 installments

Parcelas financeiras da venda.

Campos principais:

- `id`
- `sale_id`
- `installment_number`
- `value`
- `due_date`
- `status`
- `paid_at`
- `created_at`
- `updated_at`

Status:

- `pending`: pendente
- `paid`: pago/baixado
- `overdue`: vencido

Regras atuais:

- Parcelas sao geradas automaticamente na criacao da venda.
- Na edicao da venda, parcelas podem ter valor, vencimento e status ajustados.
- Ao dar baixa, a parcela recebe status `paid` e preenche `paid_at`.
- Nao e permitido dar baixa em parcelas de venda cancelada.

---

## 5. Controladores e Rotas

### 5.1 AuthController

| Metodo | Rota | Descricao |
|---|---|---|
| `showLoginForm()` | `GET /login` | Exibe formulario de login |
| `login()` | `POST /login` | Autentica usuario ativo |
| `logout()` | `POST /logout` | Encerra sessao |

### 5.2 DashboardController

| Metodo | Rota | Descricao |
|---|---|---|
| `index()` | `GET /dashboard` | Exibe indicadores e ultimas vendas |

Indicadores:

- Total de vendas concluidas.
- Valor total vendido em vendas concluidas.
- Produtos cadastrados.
- Clientes cadastrados.
- Ultimas vendas.

### 5.3 ClientController

| Metodo | Rota | Descricao |
|---|---|---|
| `index()` | `GET /clients` | Lista clientes |
| `create()` | `GET /clients/create` | Formulario de cadastro |
| `store()` | `POST /clients` | Salva cliente |
| `edit()` | `GET /clients/{client}/edit` | Formulario de edicao |
| `update()` | `PUT/PATCH /clients/{client}` | Atualiza cliente |
| `destroy()` | `DELETE /clients/{client}` | Remove ou desativa cliente |

### 5.4 ProductController

| Metodo | Rota | Descricao |
|---|---|---|
| `index()` | `GET /products` | Lista produtos |
| `create()` | `GET /products/create` | Formulario de cadastro |
| `store()` | `POST /products` | Salva produto |
| `edit()` | `GET /products/{product}/edit` | Formulario de edicao |
| `update()` | `PUT/PATCH /products/{product}` | Atualiza produto |
| `destroy()` | `DELETE /products/{product}` | Remove ou desativa produto |

### 5.5 PaymentMethodController

| Metodo | Rota | Descricao |
|---|---|---|
| `index()` | `GET /payment-methods` | Lista formas de pagamento |
| `create()` | `GET /payment-methods/create` | Formulario de cadastro |
| `store()` | `POST /payment-methods` | Salva forma de pagamento |
| `edit()` | `GET /payment-methods/{payment_method}/edit` | Formulario de edicao |
| `update()` | `PUT/PATCH /payment-methods/{payment_method}` | Atualiza forma |
| `destroy()` | `DELETE /payment-methods/{payment_method}` | Remove ou desativa forma |

### 5.6 SaleController

| Metodo | Rota | Descricao |
|---|---|---|
| `index()` | `GET /sales` | Lista vendas com filtros |
| `create()` | `GET /sales/create` | Formulario de nova venda |
| `store()` | `POST /sales` | Registra venda |
| `show()` | `GET /sales/{sale}` | Detalhes da venda |
| `edit()` | `GET /sales/{sale}/edit` | Formulario de edicao |
| `update()` | `PUT/PATCH /sales/{sale}` | Atualiza venda, estoque e parcelas |
| `destroy()` | `DELETE /sales/{sale}` | Exclui venda e retorna estoque se aplicavel |
| `generatePDF()` | `GET /sales/{sale}/pdf` | Gera PDF da venda |

Filtros da listagem:

- Cliente
- Vendedor
- Forma de pagamento
- Status
- Data inicial
- Data final

### 5.7 InstallmentController

| Metodo | Rota | Descricao |
|---|---|---|
| `markAsPaid()` | `PATCH /installments/{installment}/mark-as-paid` | Da baixa em uma parcela |

---

## 6. Fluxos Principais

### 6.1 Registro de Venda

1. Usuario autenticado acessa `Vendas > Nova Venda`.
2. Seleciona cliente opcional.
3. Seleciona forma de pagamento.
4. Adiciona um ou mais produtos.
5. Informa quantidade por produto.
6. Sistema calcula subtotal e total.
7. Usuario informa quantidade de parcelas.
8. Sistema valida estoque.
9. Sistema cria a venda.
10. Sistema grava itens.
11. Sistema gera parcelas.
12. Sistema reduz estoque.
13. Usuario e redirecionado para os detalhes da venda.

### 6.2 Edicao de Venda

1. Usuario acessa `Vendas > Editar`.
2. Pode alterar cliente, forma de pagamento e status.
3. Pode alterar produtos e quantidades.
4. Pode alterar parcelas, vencimentos e status.
5. Sistema devolve temporariamente o estoque da venda antiga.
6. Sistema valida o novo estoque necessario.
7. Sistema recalcula total e subtotais.
8. Sistema valida que a soma das parcelas bate com o total.
9. Sistema salva os novos itens e parcelas.
10. Sistema reduz estoque novamente se a venda estiver concluida.

### 6.3 Baixa de Parcela

1. Usuario acessa os detalhes da venda.
2. Na tabela de parcelas, clica em `Dar baixa`.
3. Sistema altera a parcela para `paid`.
4. Sistema grava `paid_at` com data e hora atual.
5. Saldo devedor e valor baixado sao recalculados automaticamente.

### 6.4 Saldo Devedor

O saldo devedor nao e armazenado em coluna propria. Ele e calculado pelo model `Sale`:

```text
saldo devedor = soma das parcelas cujo status != paid
```

Para vendas canceladas:

```text
saldo devedor = 0
```

---

## 7. Regras de Negocio

### 7.1 Estoque

- Produto precisa ter estoque suficiente para venda concluida.
- Ao criar venda concluida, o estoque e reduzido.
- Ao editar venda, o estoque e recalculado.
- Ao excluir venda concluida, o estoque retorna.
- Venda cancelada nao consome estoque.

### 7.2 Vendas

- Cliente e opcional.
- Vendedor e sempre o usuario autenticado.
- Forma de pagamento e obrigatoria.
- Venda precisa ter pelo menos um item.
- Status disponiveis: `completed` e `cancelled`.

### 7.3 Parcelas

- Na criacao, o sistema divide o total em parcelas mensais.
- Diferencas de centavos sao distribuidas nas primeiras parcelas.
- Na edicao, parcelas podem ser ajustadas manualmente.
- A soma das parcelas deve ser igual ao total da venda.
- Parcela paga registra `paid_at`.

### 7.4 Baixa e Financeiro

- Baixa so e permitida em venda nao cancelada.
- Parcela baixada recebe status `paid`.
- Valor baixado e a soma das parcelas pagas.
- Saldo devedor e a soma das parcelas pendentes/vencidas.

### 7.5 Exclusao de Cadastros

- Cliente com venda vinculada e desativado.
- Produto com venda vinculada e desativado.
- Forma de pagamento com venda vinculada e desativada.

---

## 8. Interface

### Telas principais

- Login
- Dashboard
- Clientes
- Produtos
- Formas de pagamento
- Vendas
- Nova venda
- Editar venda
- Detalhes da venda
- PDF da venda

### Recursos de interface

- Bootstrap 5 para layout responsivo.
- DataTables para ordenacao, busca e paginacao.
- Select2 para selects avancados.
- Alertas de sucesso e erro.
- Botoes de acao por registro.

---

## 9. Instalacao Local

### 9.1 Pre-requisitos

- PHP 8.2+
- MySQL 8.0+
- Composer

### 9.2 Configuracao

```bash
cd z:\Projetos\ProjetoEmprego\vendas
composer install
cp .env.example .env
php artisan key:generate
```

Configure o MySQL no `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vendas_db
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

Crie o banco, se ainda nao existir:

```sql
CREATE DATABASE vendas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Execute migrations e seeders:

```bash
php artisan migrate --force
php artisan db:seed --force
```

Inicie o servidor:

```bash
php artisan serve
```

Acesse:

```text
http://127.0.0.1:8000
```

Credenciais iniciais:

```text
Email: admin@vendas.local
Senha: password
```

---

## 10. Producao

Instale dependencias otimizadas:

```bash
composer install --no-dev --optimize-autoloader
```

Variaveis recomendadas:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seudominio.com.br
SESSION_SECURE_COOKIE=true
LOG_LEVEL=warning
```

Execute banco e cache:

```bash
php artisan migrate --force
composer prod:cache
```

Limpeza de cache antes/depois de deploy:

```bash
composer prod:clear
```

Servidor web:

- O document root deve apontar para `public/`.
- Apache usa `public/.htaccess`.
- Nginx deve redirecionar requisicoes inexistentes para `public/index.php`.

---

## 11. Comandos Uteis

```bash
php artisan about
php artisan route:list --except-vendor
php artisan migrate:status
php artisan migrate --force
php artisan db:seed --force
php artisan optimize:clear
composer prod:cache
composer prod:clear
composer validate --strict
```

---

## 12. Troubleshooting

### Banco `vendas_db` desconhecido

Crie o banco no MySQL:

```sql
CREATE DATABASE vendas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Depois rode:

```bash
php artisan migrate --force
php artisan db:seed --force
```

### Login nao funciona com usuario seed

Verifique se os seeders foram executados:

```bash
php artisan db:seed --force
```

Credenciais padrao:

```text
admin@vendas.local
password
```

### Alteracoes nao aparecem

Limpe caches:

```bash
composer prod:clear
```

### Erro de permissao em storage/cache

Garanta permissao de escrita em:

```text
storage/
bootstrap/cache/
```

---

## 13. Melhorias Futuras

- Relatorios financeiros por periodo.
- Grafico de vendas no dashboard.
- Controle de permissoes por perfil.
- Estorno de baixa de parcela.
- Registro de auditoria para baixas e edicoes.
- API REST para integracoes.
- Backup automatico.
- Envio de PDF por email.

---

## 14. Licenca

MIT
