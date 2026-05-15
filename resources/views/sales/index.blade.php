@extends('layout')

@section('title', 'Vendas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Vendas</h2>
    <a href="{{ route('sales.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nova Venda
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('sales.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="client_id" class="form-label">Cliente</label>
                <select class="form-select" id="client_id" name="client_id">
                    <option value="">Todos</option>
                    @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected(request('client_id') == $client->id)>{{ $client->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="seller_id" class="form-label">Vendedor</label>
                <select class="form-select" id="seller_id" name="seller_id">
                    <option value="">Todos</option>
                    @foreach($sellers as $seller)
                    <option value="{{ $seller->id }}" @selected(request('seller_id') == $seller->id)>{{ $seller->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="payment_method_id" class="form-label">Forma de Pagamento</label>
                <select class="form-select" id="payment_method_id" name="payment_method_id">
                    <option value="">Todas</option>
                    @foreach($paymentMethods as $method)
                    <option value="{{ $method->id }}" @selected(request('payment_method_id') == $method->id)>{{ $method->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Todos</option>
                    <option value="completed" @selected(request('status') === 'completed')>Concluída</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelada</option>
                </select>
            </div>

            <div class="col-md-3">
                <label for="date_start" class="form-label">Data inicial</label>
                <input type="date" class="form-control" id="date_start" name="date_start" value="{{ request('date_start') }}">
            </div>

            <div class="col-md-3">
                <label for="date_end" class="form-label">Data final</label>
                <input type="date" class="form-control" id="date_end" name="date_end" value="{{ request('date_end') }}">
            </div>

            <div class="col-md-6 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i> Filtrar
                </button>
                <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> Limpar
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Vendedor</th>
                        <th>Forma de Pagamento</th>
                        <th>Valor Total</th>
                        <th>Saldo Devedor</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                    <tr>
                        <td>#{{ $sale->id }}</td>
                        <td>{{ $sale->client->name ?? 'Sem cliente' }}</td>
                        <td>{{ $sale->seller->name }}</td>
                        <td>{{ $sale->paymentMethod->name }}</td>
                        <td>R$ {{ number_format($sale->total_value, 2, ',', '.') }}</td>
                        <td>
                            @if($sale->outstanding_balance > 0)
                            <span class="badge bg-warning text-dark">R$ {{ number_format($sale->outstanding_balance, 2, ',', '.') }}</span>
                            @else
                            <span class="badge bg-success">Quitada</span>
                            @endif
                        </td>
                        <td>{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($sale->status === 'completed')
                            <span class="badge bg-success">Concluída</span>
                            @else
                            <span class="badge bg-danger">Cancelada</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i> Visualizar
                            </a>
                            <a href="{{ route('sales.pdf', $sale) }}" class="btn btn-sm btn-danger" target="_blank">
                                <i class="bi bi-file-pdf"></i> PDF
                            </a>
                            <a href="{{ route('sales.edit', $sale) }}" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                            <form action="{{ route('sales.destroy', $sale) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('.datatable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'
            }
        });
    });
</script>
@endsection
