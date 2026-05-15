@extends('layout')

@section('title', 'Nova Venda')

@section('content')
<h2 class="mb-4">Nova Venda</h2>

<div class="card">
    <div class="card-body">
        <form id="saleForm" action="{{ route('sales.store') }}" method="POST">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="client_id" class="form-label">Cliente (Opcional)</label>
                    <select class="form-select @error('client_id') is-invalid @enderror" id="client_id" name="client_id">
                        <option value="">Selecione um cliente</option>
                        @foreach($clients as $client)
                        <option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>
                            {{ $client->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('client_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="payment_method_id" class="form-label">Forma de Pagamento *</label>
                    <select class="form-select @error('payment_method_id') is-invalid @enderror" id="payment_method_id" name="payment_method_id" required>
                        <option value="">Selecione uma forma de pagamento</option>
                        @foreach($paymentMethods as $method)
                        <option value="{{ $method->id }}" @selected(old('payment_method_id') == $method->id)>
                            {{ $method->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('payment_method_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <h5 class="mb-3">Itens da Venda</h5>

            <div id="itemsContainer">
                <div class="row item-row mb-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Produto *</label>
                        <select class="form-select product-select" name="items[0][product_id]" required>
                            <option value="">Selecione um produto</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                {{ $product->name }} - R$ {{ number_format($product->price, 2, ',', '.') }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Quantidade *</label>
                        <input type="number" class="form-control quantity-input" name="items[0][quantity]" min="1" value="1" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Subtotal</label>
                        <input type="text" class="form-control subtotal-display" readonly>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-item">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" id="addItem" class="btn btn-secondary mb-3">
                <i class="bi bi-plus-circle"></i> Adicionar Produto
            </button>

            <hr>

            <div class="row mb-3">
                <div class="col-md-6"></div>
                <div class="col-md-6">
                    <div class="input-group input-group-lg">
                        <span class="input-group-text">Total da Venda:</span>
                        <input type="text" id="totalDisplay" class="form-control" value="R$ 0,00" readonly>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="installments_count" class="form-label">Número de Parcelas *</label>
                <input type="number" class="form-control" id="installments_count" name="installments_count" min="1" value="1" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle"></i> Registrar Venda
                </button>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary">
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
        let itemCount = 1;

        function calculateTotal() {
            let total = 0;
            $('[name^="items["][name$="][quantity]"]').each(function() {
                const row = $(this).closest('.item-row');
                const quantity = parseInt($(this).val()) || 0;
                const product = row.find('.product-select').val();
                const price = row.find('.product-select option:selected').data('price') || 0;
                const subtotal = quantity * price;
                row.find('.subtotal-display').val('R$ ' + subtotal.toLocaleString('pt-BR', {minimumFractionDigits: 2}));
                total += subtotal;
            });
            $('#totalDisplay').val('R$ ' + total.toLocaleString('pt-BR', {minimumFractionDigits: 2}));
        }

        $(document).on('change', '.product-select, .quantity-input', function() {
            calculateTotal();
        });

        $('#addItem').click(function() {
            const newRow = `
                <div class="row item-row mb-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label">Produto *</label>
                        <select class="form-select product-select" name="items[${itemCount}][product_id]" required>
                            <option value="">Selecione um produto</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" data-price="{{ $product->price }}">
                                {{ $product->name }} - R$ {{ number_format($product->price, 2, ',', '.') }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Quantidade *</label>
                        <input type="number" class="form-control quantity-input" name="items[${itemCount}][quantity]" min="1" value="1" required>
                    </div>
                    <div class="col-md-2">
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
            $(this).closest('.item-row').remove();
            calculateTotal();
        });

        calculateTotal();
    });
</script>
@endsection
