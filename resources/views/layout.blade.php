<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Controle de Vendas')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #f5f5f5;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 0.75rem 1rem;
            display: block;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: white;
        }
        .main-content {
            padding: 2rem;
        }
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .navbar {
            background: white;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        @media (max-width: 768px) {
            .app-shell {
                flex-direction: column;
            }
            .sidebar {
                min-height: auto;
                width: 100% !important;
            }
            .main-content {
                padding: 1rem;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="app-shell d-flex" style="min-height: 100vh;">
        <!-- Sidebar -->
        @auth
        <div class="sidebar p-3" style="width: 250px;">
            <h4 class="mb-4">
                <i class="bi bi-cart-check"></i> Vendas
            </h4>
            <nav>
                <a href="{{ route('dashboard') }}" class="@if(Route::currentRouteName() === 'dashboard') active @endif">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                <a href="{{ route('sales.index') }}" class="@if(str_contains(Route::currentRouteName(), 'sales')) active @endif">
                    <i class="bi bi-receipt"></i> Vendas
                </a>
                <a href="{{ route('clients.index') }}" class="@if(str_contains(Route::currentRouteName(), 'clients')) active @endif">
                    <i class="bi bi-people"></i> Clientes
                </a>
                <a href="{{ route('products.index') }}" class="@if(str_contains(Route::currentRouteName(), 'products')) active @endif">
                    <i class="bi bi-box"></i> Produtos
                </a>
                <a href="{{ route('payment-methods.index') }}" class="@if(str_contains(Route::currentRouteName(), 'payment-methods')) active @endif">
                    <i class="bi bi-credit-card"></i> Formas de Pagamento
                </a>
                <hr class="bg-white">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right"></i> Sair
                    </button>
                </form>
            </nav>
        </div>
        @endauth

        <!-- Main Content -->
        <div class="flex-grow-1">
            @auth
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid">
                    <span class="navbar-text ms-auto">
                        <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                    </span>
                </div>
            </nav>
            @endauth

            <div class="main-content">
                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Erro!</strong>
                    @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('select.form-select').select2({
                width: '100%'
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
