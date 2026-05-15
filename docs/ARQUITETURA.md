# Sistema de Controle de Vendas - Estrutura Tecnica

## Arquitetura

O projeto segue a arquitetura padrão do Laravel 12 com a seguinte estrutura:

```
vendas/
├── app/
│   ├── Http/
│   │   ├── Controllers/          # Controladores (requisicoes HTTP)
│   │   │   ├── AuthController
│   │   │   ├── DashboardController
│   │   │   ├── ClientController
│   │   │   ├── InstallmentController
│   │   │   ├── ProductController
│   │   │   ├── PaymentMethodController
│   │   │   └── SaleController
│   │   └── Middleware/           # Middleware (autenticação, etc)
│   └── Models/                   # Modelos Eloquent (dados)
│       ├── User
│       ├── Client
│       ├── Product
│       ├── PaymentMethod
│       ├── Sale
│       ├── SaleItem
│       └── Installment
├── database/
│   ├── migrations/               # Migrações (criação de tabelas)
│   └── seeders/                  # Seeders (dados iniciais)
├── resources/
│   └── views/                    # Templates Blade
│       ├── auth/
│       ├── dashboard/
│       ├── clients/
│       ├── products/
│       ├── sales/
│       ├── payment-methods/
│       └── layout.blade.php      # Layout principal
├── routes/
│   └── web.php                   # Definições de rotas
├── config/                       # Configurações
├── bootstrap/                    # Inicialização
├── public/                       # Arquivos públicos
└── storage/                      # Logs e cache
```

## Modelos de Dados

### Users
- Usuários do sistema (vendedores)
- Autenticação e autorização

### Clients
- Cadastro de clientes
- Informações de contato (opcional)

### Products
- Catálogo de produtos
- Controle de estoque

### PaymentMethods
- Formas de pagamento disponíveis

### Sales
- Registro de vendas
- Relacionamento com cliente, vendedor e forma de pagamento

### SaleItems
- Itens individuais de uma venda
- Quantidade e preço de cada produto

### Installments
- Parcelas de uma venda
- Data de vencimento, status de pagamento e data de baixa (`paid_at`)

## Fluxo de Vendas

1. **Autenticação**: Usuário faz login
2. **Dashboard**: Visualiza indicadores
3. **Nova Venda**:
   - Seleciona cliente (opcional)
   - Escolhe forma de pagamento
   - Adiciona produtos
   - Define número de parcelas
   - Sistema calcula subtotais e total
   - Estoque é reduzido automaticamente
   - Parcelas são geradas
4. **Consulta**: Visualiza vendas realizadas
5. **Baixa**: Marca parcelas como pagas e atualiza saldo devedor
6. **Exportacao**: Gera PDF da venda

## Controladores Principais

### AuthController
- `showLoginForm()` - Formulário de login
- `login()` - Processa login
- `logout()` - Realiza logout

### DashboardController
- `index()` - Exibe dashboard com indicadores

### ClientController
- CRUD completo (Create, Read, Update, Delete)
- Listagem com filtros

### ProductController
- CRUD completo
- Controle de estoque

### SaleController
- CRUD de vendas
- Cálculo automático de totais
- Geração de parcelas
- Controle de estoque
- Exportação de PDF

### InstallmentController
- `markAsPaid()` - Da baixa em uma parcela e registra `paid_at`

### PaymentMethodController
- Gerenciamento de formas de pagamento

## Regras de Negócio Implementadas

1. **Controle de Estoque**
   - Reduz automaticamente ao vender
   - Recalcula ao editar venda
   - Aumenta ao excluir venda concluida

2. **Cálculo de Parcelas**
   - Divide o valor total igualmente
   - Gera datas de vencimento
   - Permite ajuste manual na edicao

3. **Baixa e Saldo Devedor**
   - Parcela baixada recebe status `paid`
   - Data de baixa e gravada em `paid_at`
   - Saldo devedor e calculado pelas parcelas nao pagas

4. **Autenticação**
   - Usuário obrigatório para operar
   - Vendedor associado automaticamente

5. **Validação**
   - Estoque suficiente
   - Dados obrigatórios preenchidos
   - Soma das parcelas igual ao total da venda

## Stack Tecnológico

- **PHP 8.2+**: Linguagem backend
- **Laravel 12**: Framework web
- **MySQL**: Banco de dados
- **Bootstrap 5**: Framework frontend
- **jQuery**: Interatividade
- **AJAX**: Requisições assíncronas
- **DataTables**: Listagens com filtros
- **Select2**: Campos de seleção avançada
- **DOMPDF**: Geração de PDF

## Próximas Melhorias

- [ ] Relatórios avançados
- [ ] Controle de permissões por usuário
- [ ] Estorno de baixa de parcela
- [ ] Auditoria de operações financeiras
- [ ] API REST
- [ ] Aplicativo mobile
- [ ] Dashboard com gráficos
- [ ] Integração com gateway de pagamento
- [ ] Backup automático

## Segurança

- Autenticação obrigatória
- Proteção contra CSRF
- Validação em servidor
- Prepared statements (Eloquent)
- Sessions seguras
