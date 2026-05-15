# Sistema de Controle de Vendas

Sistema web para gestão de vendas, clientes, produtos, formas de pagamento e parcelamentos.

## Tecnologias

- **Backend**: PHP 8.2+, Laravel 12
- **Frontend**: Bootstrap 5, jQuery, AJAX
- **Database**: MySQL
- **Bibliotecas**: DataTables, Select2, DOMPDF

## Instalação

### Pré-requisitos
- PHP 8.2+
- MySQL 8.0+
- Composer
- Node.js (opcional, para assets)

### Passos

1. **Clone/Configure o projeto**
```bash
cd z:\Projetos\ProjetoEmprego\vendas
```

2. **Instale as dependências**
```bash
composer install
```

3. **Configure o arquivo .env**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure o banco de dados no .env**
```
DB_DATABASE=vendas_db
DB_USERNAME=root
DB_PASSWORD=sua_senha
```

5. **Execute as migrações**
```bash
php artisan migrate
php artisan db:seed
```

6. **Inicie o servidor**
```bash
php artisan serve
```

Acesse: http://localhost:8000

## Produção

1. **Instale dependências sem pacotes de desenvolvimento**
```bash
composer install --no-dev --optimize-autoloader
```

2. **Configure o ambiente**
```bash
cp .env.example .env
php artisan key:generate
```

No `.env` de produção, mantenha:
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://seudominio.com.br
SESSION_SECURE_COOKIE=true
```

3. **Execute banco e caches**
```bash
php artisan migrate --force
composer prod:cache
```

4. **Servidor web**

Configure o document root para a pasta `public/`. O projeto inclui `public/index.php` e `public/.htaccess` para Apache; em Nginx, a regra deve encaminhar requisições inexistentes para `public/index.php`.

Para limpar caches antes de uma nova publicação:
```bash
composer prod:clear
```

## Estrutura do Projeto

```
vendas/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controladores
│   │   └── Middleware/      # Middleware
│   ├── Models/              # Modelos do Eloquent
│   └── Traits/              # Traits reutilizáveis
├── database/
│   ├── migrations/          # Migrações
│   └── seeders/             # Seeders
├── resources/
│   ├── views/               # Templates Blade
│   ├── css/                 # Estilos
│   └── js/                  # Scripts
├── routes/                  # Definições de rotas
├── config/                  # Arquivos de configuração
├── public/                  # Arquivos públicos
└── storage/                 # Logs e cache
```

## Funcionalidades

- ✅ Autenticação de usuários
- ✅ Dashboard com indicadores
- ✅ Cadastro de clientes
- ✅ Cadastro de produtos
- ✅ Gestão de estoque
- ✅ Registro de vendas
- ✅ Controle de formas de pagamento
- ✅ Parcelamento de vendas
- ✅ Baixa de parcelas
- ✅ Saldo devedor automático
- ✅ Geração de PDF
- ✅ Filtros avançados
- ✅ Histórico de operações

## Documentação Completa

Veja [DOCUMENTACAO_TECNICA.md](./DOCUMENTACAO_TECNICA.md) e [docs/ARQUITETURA.md](./docs/ARQUITETURA.md) para detalhes completos do sistema.

## Licença

MIT
