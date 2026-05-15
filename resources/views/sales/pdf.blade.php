<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Venda #{{ $sale->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            border-bottom: 2px solid #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-section h3 {
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
        }
        .text-right {
            text-align: right;
        }
        .total-row td {
            font-weight: bold;
            background-color: #f5f5f5;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>COMPROVANTE DE VENDA</h1>
        <p>Venda #{{ $sale->id }} - {{ $sale->sale_date->format('d/m/Y H:i') }}</p>
    </div>

    <div class="info-section">
        <h3>Informações da Venda</h3>
        <p><strong>Vendedor:</strong> {{ $sale->seller->name }}</p>
        <p><strong>Cliente:</strong> {{ $sale->client->name ?? 'Sem cliente' }}</p>
        <p><strong>Forma de Pagamento:</strong> {{ $sale->paymentMethod->name }}</p>
        <p><strong>Valor Baixado:</strong> R$ {{ number_format($sale->paid_amount, 2, ',', '.') }}</p>
        <p><strong>Saldo Devedor:</strong> R$ {{ number_format($sale->outstanding_balance, 2, ',', '.') }}</p>
    </div>

    <div class="info-section">
        <h3>Itens</h3>
        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th class="text-right">Preço Unitário</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td class="text-right">R$ {{ number_format($item->unit_price, 2, ',', '.') }}</td>
                    <td class="text-right">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="3" class="text-right">TOTAL:</td>
                    <td class="text-right">R$ {{ number_format($sale->total_value, 2, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="info-section">
        <h3>Parcelas</h3>
        <table>
            <thead>
                <tr>
                    <th>Parcela</th>
                    <th class="text-right">Valor</th>
                    <th>Vencimento</th>
                    <th>Status</th>
                    <th>Baixa</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->installments as $installment)
                <tr>
                    <td>{{ $installment->installment_number }}/{{ count($sale->installments) }}</td>
                    <td class="text-right">R$ {{ number_format($installment->value, 2, ',', '.') }}</td>
                    <td>{{ $installment->due_date->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($installment->status) }}</td>
                    <td>{{ $installment->paid_at?->format('d/m/Y H:i') ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p style="text-align: center; margin-top: 40px; color: #999;">
        Gerado em {{ now()->format('d/m/Y H:i:s') }}
    </p>
</body>
</html>
