<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Installment;
use App\Models\Client;
use App\Models\Product;
use App\Models\PaymentMethod;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Exibir lista de vendas
     */
    public function index(Request $request)
    {
        $sales = Sale::with(['client', 'seller', 'paymentMethod', 'installments'])
            ->when($request->filled('client_id'), fn ($query) => $query->where('client_id', $request->client_id))
            ->when($request->filled('seller_id'), fn ($query) => $query->where('seller_id', $request->seller_id))
            ->when($request->filled('payment_method_id'), fn ($query) => $query->where('payment_method_id', $request->payment_method_id))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('date_start'), fn ($query) => $query->whereDate('sale_date', '>=', $request->date_start))
            ->when($request->filled('date_end'), fn ($query) => $query->whereDate('sale_date', '<=', $request->date_end))
            ->latest()
            ->get();

        $clients = Client::orderBy('name')->get();
        $sellers = User::orderBy('name')->get();
        $paymentMethods = PaymentMethod::orderBy('name')->get();

        return view('sales.index', compact('sales', 'clients', 'sellers', 'paymentMethods'));
    }

    /**
     * Exibir formulário de criação de venda
     */
    public function create()
    {
        $clients = Client::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();
        $paymentMethods = PaymentMethod::where('is_active', true)->get();

        return view('sales.create', compact('clients', 'products', 'paymentMethods'));
    }

    /**
     * Armazenar nova venda
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'installments_count' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            // Calcular valor total
            $totalValue = 0;
            $items = [];

            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->firstOrFail();
                
                // Verificar estoque
                if ($product->quantity_stock < $item['quantity']) {
                    throw new \Exception("Estoque insuficiente para o produto: {$product->name}");
                }

                $subtotal = $product->price * $item['quantity'];
                $totalValue += $subtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ];

                // Reduzir estoque
                $product->decrement('quantity_stock', $item['quantity']);
            }

            // Criar venda
            $sale = Sale::create([
                'client_id' => $validated['client_id'] ?? null,
                'seller_id' => Auth::id(),
                'payment_method_id' => $validated['payment_method_id'],
                'total_value' => $totalValue,
                'sale_date' => now(),
                'status' => 'completed',
            ]);

            // Adicionar itens da venda
            foreach ($items as $item) {
                $item['sale_id'] = $sale->id;
                SaleItem::create($item);
            }

            // Gerar parcelas
            $totalCents = (int) round($totalValue * 100);
            $baseInstallmentCents = intdiv($totalCents, $validated['installments_count']);
            $remainderCents = $totalCents % $validated['installments_count'];
            $dueDate = now()->addMonth();

            for ($i = 1; $i <= $validated['installments_count']; $i++) {
                $installmentCents = $baseInstallmentCents + ($i <= $remainderCents ? 1 : 0);

                Installment::create([
                    'sale_id' => $sale->id,
                    'installment_number' => $i,
                    'value' => $installmentCents / 100,
                    'due_date' => $dueDate->copy()->addMonths($i - 1),
                    'status' => 'pending',
                ]);
            }

            DB::commit();

            return redirect()->route('sales.show', $sale)->with('success', 'Venda registrada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Exibir detalhes da venda
     */
    public function show(Sale $sale)
    {
        $sale->load(['client', 'seller', 'paymentMethod', 'items.product', 'installments']);
        return view('sales.show', compact('sale'));
    }

    /**
     * Exibir formulário de edição
     */
    public function edit(Sale $sale)
    {
        $sale->load(['items.product', 'installments']);

        $saleProductIds = $sale->items->pluck('product_id');
        $clients = Client::where('is_active', true)
            ->orWhereKey($sale->client_id)
            ->orderBy('name')
            ->get();
        $products = Product::where('is_active', true)
            ->orWhereIn('id', $saleProductIds)
            ->orderBy('name')
            ->get();
        $paymentMethods = PaymentMethod::where('is_active', true)
            ->orWhereKey($sale->payment_method_id)
            ->orderBy('name')
            ->get();

        return view('sales.edit', compact('sale', 'clients', 'products', 'paymentMethods'));
    }

    /**
     * Atualizar venda e recalcular estoque/parcelas
     */
    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'client_id' => 'nullable|exists:clients,id',
            'payment_method_id' => 'required|exists:payment_methods,id',
            'status' => 'required|in:completed,cancelled',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'installments' => 'required|array|min:1',
            'installments.*.id' => 'nullable|exists:installments,id',
            'installments.*.value' => 'required|numeric|min:0.01',
            'installments.*.due_date' => 'required|date',
            'installments.*.status' => 'required|in:pending,paid,overdue',
        ]);

        DB::beginTransaction();

        try {
            $sale->load(['items.product', 'installments']);
            $currentProductIds = $sale->items->pluck('product_id');

            if ($sale->status === 'completed') {
                foreach ($sale->items as $item) {
                    $item->product()->lockForUpdate()->first()?->increment('quantity_stock', $item->quantity);
                }
            }

            $totalValue = 0;
            $items = [];

            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])->lockForUpdate()->firstOrFail();

                if (! $product->is_active && ! $currentProductIds->contains($product->id)) {
                    throw new \Exception("Produto inativo não pode ser adicionado à venda: {$product->name}");
                }

                if ($validated['status'] === 'completed' && $product->quantity_stock < $item['quantity']) {
                    throw new \Exception("Estoque insuficiente para o produto: {$product->name}");
                }

                $subtotal = $product->price * $item['quantity'];
                $totalValue += $subtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ];

                if ($validated['status'] === 'completed') {
                    $product->decrement('quantity_stock', $item['quantity']);
                }
            }

            $totalCents = (int) round($totalValue * 100);
            $installmentsCents = array_sum(array_map(
                fn ($installment) => (int) round(((float) $installment['value']) * 100),
                $validated['installments']
            ));

            if ($installmentsCents !== $totalCents) {
                throw new \Exception('A soma das parcelas precisa ser igual ao total da venda.');
            }

            $sale->update([
                'client_id' => $validated['client_id'] ?? null,
                'payment_method_id' => $validated['payment_method_id'],
                'total_value' => $totalValue,
                'status' => $validated['status'],
            ]);

            $existingInstallments = $sale->installments->keyBy('id');

            $sale->items()->delete();
            foreach ($items as $item) {
                $sale->items()->create($item);
            }

            $sale->installments()->delete();
            foreach (array_values($validated['installments']) as $index => $installment) {
                $existingPaidAt = isset($installment['id'])
                    ? $existingInstallments->get((int) $installment['id'])?->paid_at
                    : null;

                $sale->installments()->create([
                    'installment_number' => $index + 1,
                    'value' => $installment['value'],
                    'due_date' => $installment['due_date'],
                    'status' => $installment['status'],
                    'paid_at' => $installment['status'] === 'paid' ? ($existingPaidAt ?? now()) : null,
                ]);
            }

            DB::commit();

            return redirect()->route('sales.show', $sale)->with('success', 'Venda atualizada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Deletar venda
     */
    public function destroy(Sale $sale)
    {
        DB::beginTransaction();

        try {
            if ($sale->status === 'completed') {
                foreach ($sale->items as $item) {
                    $item->product->increment('quantity_stock', $item->quantity);
                }
            }

            $sale->delete();
            DB::commit();

            return redirect()->route('sales.index')->with('success', 'Venda deletada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erro ao deletar venda: ' . $e->getMessage()]);
        }
    }

    /**
     * Gerar PDF da venda
     */
    public function generatePDF(Sale $sale)
    {
        $sale->load(['client', 'seller', 'paymentMethod', 'items.product', 'installments']);

        return Pdf::loadView('sales.pdf', compact('sale'))
            ->setPaper('a4')
            ->stream('venda-' . $sale->id . '.pdf');
    }
}
