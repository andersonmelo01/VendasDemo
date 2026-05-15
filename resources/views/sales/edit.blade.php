@extends('layout')

@section('title', 'Editar Venda #' . $sale->id)

@section('content')
@php
    $itemRows = old('items') ?? $sale->items->map(fn ($item) => [
        'product_id' => $item->product_id,
        'quantity' => $item->quantity,
    ])->values()->toArray();

    $installmentRows = old('installments') ?? $sale->installments->map(fn ($installment) => [
        'id' => $installment->id,
        'value' => $installment->value,
        'due_date' => $installment->due_date->format('Y-m-d'),
        'status' => $installment->status,
    ])->values()->toArray();
@endphp

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Editar Venda #{{ $sale->id }}</h2>
    <a href="{{ route('sales.show', $sale) }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Voltar
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form id="saleForm" action="{{ route('sales.update', $sale) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="client_id" class="form-label">Cliente (Opcional)</label>
                    <select class="form-select @error('client_id') is-invalid @enderror" id="client_id" name="client_id">
                        <option value="">Sem cliente</option>
                        @foreach($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id', $sale->client_id) == $client->id)>
                            {{ $client->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('client_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="payment_method_id" class="form-label">Forma de Pagamento *</label>
                    <select class="form-select @error('payment_method_id') is-invalid @enderror" id="payment_method_id" name="payment_method_id" required>
                        @foreach($paymentMethods as $method)
                        <option value="{{ $method->id }}" @selected(old('payment_method_id', $sale->payment_method_id) == $method->id)>
                            {{ $method->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('payment_method_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label">Status *</label>
                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                        <option value="completed" @selected(old('status', $sale->status) === 'completed')>Concluída</option>
                        <option value="cancelled" @selected(old('status', $sale->status) === 'cancelled')>Cancelada</option>
                    </select>
                    @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <h5 class="mb-3">Itens da Venda</h5>

            <div id="itemsContainer">
                @foreach($itemRows as $index => $item)
                <div class="row item-row mb-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Produto *</label>
                        <select class="form-select product-select" name="items[{{ $index }}][product_id]" required>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}" @selected(($item['product_id'] ?? null) == $product->id)>
                                {{ $product->name }} - R$ {{ number_format($product->price, 2, ',', '.') }}{{ $product->is_active ? '' : ' (inativo)' }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Quantidade *</label>
                        <input type="number" class="form-control quantity-input" name="items[{{ $index }}][quantity]" min="1" value="{{ $item['quantity'] ?? 1 }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Subtotal</label>
                        <input type="text" class="form-control subtotal-display" readonly>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-item">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            <button type="button" id="addItem" class="btn btn-secondary mb-3">
                <i class="bi bi-plus-circle"></i> Adicionar Produto
            </button>

            <div class="row mb-4">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text">Total:</span>
                        <input type="text" id="totalDisplay" class="form-control" value="R$ 0,00" readonly>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Parcelas</h5>
                <div class="d-flex gap-2">
                    <button type="button" id="addInstallment" class="btn btn-outline-secondary">
                        <i class="bi bi-plus-circle"></i> Adicionar Parcela
                    </button>
                    <button type="button" id="distributeInstallments" class="btn btn-outline-primary">
                        <i class="bi bi-calculator"></i> Distribuir Total
                    </button>
                </div>
            </div>

            <div id="installmentsContainer">
                @foreach($installmentRows as $index => $installment)
                <div class="row installment-row mb-3 align-items-end">
                    <input type="hidden" name="installments[{{ $index }}][id]" value="{{ $installment['id'] ?? '' }}">
                    <div class="col-md-2">
                        <label class="form-label">Parcela</label>
                        <input type="text" class="form-control installment-number" value="{{ $index + 1 }}/{{ count($installmentRows) }}" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Valor *</label>
                        <input type="number" step="0.01" min="0.01" class="form-control installment-value" name="installments[{{ $index }}][value]" value="{{ $installment['value'] }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Vencimento *</label>
                        <input type="date" class="form-control" name="installments[{{ $index }}][due_date]" value="{{ $installment['due_date'] }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status *</label>
                        <select class="form-select" name="installments[{{ $index }}][status]" required>
                            <option value="pending" @selected(($installment['status'] ?? null) === 'pending')>Pendente</option>
                            <option value="paid" @selected(($installment['status'] ?? null) === 'paid')>Pago</option>
                            <option value="overdue" @selected(($installment['status'] ?? null) === 'overdue')>Vencido</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-installment">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Atualizar Venda
                </button>
                <a href="{{ route('sales.show', $sale) }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        let itemCount = {{ count($itemRows) }};
        let installmentCount = {{ count($installmentRows) }};

        function formatCurrency(value) {
            return 'R$ ' + value.toLocaleString('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        }

        function getTotal() {
            let total = 0;
            $('.item-row').each(function() {
                const row = $(this);
                const quantity = parseInt(row.find('.quantity-input').val()) || 0;
                const price = parseFloat(row.find('.product-select option:selected').data('price')) || 0;
                total += quantity * price;
            });

            return total;
        }

        function calculateTotal() {
            $('.item-row').each(function() {
                const row = $(this);
                const quantity = parseInt(row.find('.quantity-input').val()) || 0;
                const price = parseFloat(row.find('.product-select option:selected').data('price')) || 0;
                row.find('.subtotal-display').val(formatCurrency(quantity * price));
            });

            $('#totalDisplay').val(formatCurrency(getTotal()));
        }

        function refreshInstallmentNumbers() {
            const total = $('.installment-row').length;

            $('.installment-row').each(function(index) {
                $(this).find('.installment-number').val((index + 1) + '/' + total);
                $(this).find('[name]').each(function() {
                    this.name = this.name.replace(/installments\[\d+\]/, 'installments[' + index + ']');
                });
            });

            installmentCount = total;
        }

        function distributeInstallments() {
            const rows = $('.installment-row');
            const totalRows = rows.length;

            if (totalRows === 0) {
                return;
            }

            const totalCents = Math.round(getTotal() * 100);
            const baseCents = Math.floor(totalCents / totalRows);
            const remainder = totalCents % totalRows;

            rows.each(function(index) {
                const cents = baseCents + (index < remainder ? 1 : 0);
                $(this).find('.installment-value').val((cents / 100).toFixed(2));
            });
        }

        $(document).on('change keyup', '.product-select, .quantity-input', function() {
            calculateTotal();
        });

        $('#addItem').click(function() {
            const newRow = `
                <div class="row item-row mb-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Produto *</label>
                        <select class="form-select product-select" name="items[${itemCount}][product_id]" required>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                {{ $product->name }} - R$ {{ number_format($product->price, 2, ',', '.') }}{{ $product->is_active ? '' : ' (inativo)' }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Quantidade *</label>
                        <input type="number" class="form-control quantity-input" name="items[${itemCount}][quantity]" min="1" value="1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Subtotal</label>
                        <input type="text" class="form-control subtotal-display" readonly>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-item">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;

            $('#itemsContainer').append(newRow);
            itemCount++;
            calculateTotal();
        });

        $(document).on('click', '.remove-item', function() {
            if ($('.item-row').length > 1) {
                $(this).closest('.item-row').remove();
                calculateTotal();
            }
        });

        $('#addInstallment').click(function() {
            const today = new Date().toISOString().slice(0, 10);
            const newRow = `
                <div class="row installment-row mb-3 align-items-end">
                    <input type="hidden" name="installments[${installmentCount}][id]" value="">
                    <div class="col-md-2">
                        <label class="form-label">Parcela</label>
                        <input type="text" class="form-control installment-number" readonly>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Valor *</label>
                        <input type="number" step="0.01" min="0.01" class="form-control installment-value" name="installments[${installmentCount}][value]" value="0.01" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Vencimento *</label>
                        <input type="date" class="form-control" name="installments[${installmentCount}][due_date]" value="${today}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status *</label>
                        <select class="form-select" name="installments[${installmentCount}][status]" required>
                            <option value="pending">Pendente</option>
                            <option value="paid">Pago</option>
                            <option value="overdue">Vencido</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-installment">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `;

            $('#installmentsContainer').append(newRow);
            refreshInstallmentNumbers();
        });

        $(document).on('click', '.remove-installment', function() {
            if ($('.installment-row').length > 1) {
                $(this).closest('.installment-row').remove();
                refreshInstallmentNumbers();
            }
        });

        $('#distributeInstallments').click(function() {
            distributeInstallments();
        });

        calculateTotal();
        refreshInstallmentNumbers();
    });
</script>
@endsection
