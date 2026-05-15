@extends('layout')

@section('title', 'Detalhes da Venda #' . $sale->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Venda #{{ $sale->id }}</h2>
    <div>
        <a href="{{ route('sales.edit', $sale) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Editar
        </a>
        <a href="{{ route('sales.pdf', $sale) }}" class="btn btn-danger" target="_blank">
            <i class="bi bi-file-pdf"></i> Exportar PDF
        </a>
        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Informações da Venda</div>
            <div class="card-body">
                <p><strong>Data:</strong> {{ $sale->sale_date->format('d/m/Y H:i') }}</p>
                <p>
                    <strong>Status:</strong>
                    @if($sale->status === 'completed')
                    <span class="badge bg-success">Concluída</span>
                    @else
                    <span class="badge bg-danger">Cancelada</span>
                    @endif
                </p>
                <p><strong>Vendedor:</strong> {{ $sale->seller->name }}</p>
                <p><strong>Cliente:</strong> {{ $sale->client->name ?? 'Sem cliente' }}</p>
                <p><strong>Forma de Pagamento:</strong> {{ $sale->paymentMethod->name }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Resumo Financeiro</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <h4>R$ {{ number_format($sale->total_value, 2, ',', '.') }}</h4>
                        <small class="text-muted">Valor Total</small>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <h4 class="text-success">R$ {{ number_format($sale->paid_amount, 2, ',', '.') }}</h4>
                        <small class="text-muted">Valor Baixado</small>
                    </div>
                    <div class="col-md-4">
                        <h4 class="{{ $sale->outstanding_balance > 0 ? 'text-warning' : 'text-success' }}">
                            R$ {{ number_format($sale->outstanding_balance, 2, ',', '.') }}
                        </h4>
                        <small class="text-muted">Saldo Devedor</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Itens da Venda</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Quantidade</th>
                        <th>Preço Unitário</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>R$ {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                        <td>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Parcelas</div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Parcela</th>
                        <th>Valor</th>
                        <th>Vencimento</th>
                        <th>Status</th>
                        <th>Baixa</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->installments as $installment)
                    <tr>
                        <td>{{ $installment->installment_number }}/{{ count($sale->installments) }}</td>
                        <td>R$ {{ number_format($installment->value, 2, ',', '.') }}</td>
                        <td>{{ $installment->due_date->format('d/m/Y') }}</td>
                        <td>
                            @if($installment->status === 'pending')
                            <span class="badge bg-warning">Pendente</span>
                            @elseif($installment->status === 'paid')
                            <span class="badge bg-success">Pago</span>
                            @else
                            <span class="badge bg-danger">Vencido</span>
                            @endif
                        </td>
                        <td>{{ $installment->paid_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>
                            @if($sale->status !== 'cancelled' && $installment->status !== 'paid')
                            <form action="{{ route('installments.mark-as-paid', $installment) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmar baixa desta parcela?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success">
                                    <i class="bi bi-check2-circle"></i> Dar baixa
                                </button>
                            </form>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
