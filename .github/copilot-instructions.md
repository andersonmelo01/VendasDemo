<!-- Use this file to provide workspace-specific custom instructions to Copilot. For more details, visit https://code.visualstudio.com/docs/copilot/copilot-customization#_use-a-githubcopilotinstructionsmd-file -->

## Projeto: Sistema de Controle de Vendas

Este é um projeto Laravel 12 para gestão de vendas, clientes, produtos e parcelamentos.

### Estrutura do Projeto

- **Backend**: Laravel 12 com PHP 8.2+
- **Frontend**: Bootstrap 5, jQuery, AJAX
- **Database**: MySQL
- **Arquitetura**: MVC com Eloquent ORM

### Stack Utilizado

- Laravel 12
- PHP 8.2+
- MySQL
- Bootstrap 5
- jQuery
- DataTables
- Select2
- DOMPDF

### Convenções de Código

1. **Controladores**: `{NomeRecurso}Controller` no namespace `App\Http\Controllers`
2. **Modelos**: `{NomeRecurso}` no namespace `App\Models`
3. **Migrações**: `{YYYY_MM_DD_HHMMSS}_create_{table_name}_table.php`
4. **Views**: Organizadas por recurso em `resources/views/{recurso}/`
5. **Rotas**: RESTful em `routes/web.php`

### Principais Funcionalidades

- ✅ Autenticação de usuários
- ✅ Dashboard com indicadores
- ✅ CRUD de clientes
- ✅ CRUD de produtos
- ✅ Controle de estoque automático
- ✅ Registro de vendas com múltiplos itens
- ✅ Geração de parcelamentos
- ✅ Formas de pagamento
- ✅ Exportação de PDF
- ✅ Listagens com DataTables

### Como Começar

1. Instalar dependências: `composer install`
2. Configurar .env com credenciais do BD
3. Gerar APP_KEY: `php artisan key:generate`
4. Executar migrações: `php artisan migrate`
5. Executar seeders: `php artisan seed`
6. Iniciar servidor: `php artisan serve`

### Credenciais Padrão

- **Email**: `admin@vendas.local`
- **Senha**: `password`

### Próximas Melhorias

- Integrar DOMPDF para PDF
- Adicionar relatórios avançados
- Controle de permissões por papel
- API REST
- Dashboard com gráficos
