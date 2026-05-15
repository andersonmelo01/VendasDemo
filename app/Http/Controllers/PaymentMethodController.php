<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    /**
     * Exibir lista de formas de pagamento
     */
    public function index()
    {
        $paymentMethods = PaymentMethod::latest()->get();
        return view('payment-methods.index', compact('paymentMethods'));
    }

    /**
     * Exibir formulário de criação
     */
    public function create()
    {
        return view('payment-methods.create');
    }

    /**
     * Armazenar nova forma de pagamento
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:payment_methods',
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        PaymentMethod::create($validated);
        return redirect()->route('payment-methods.index')->with('success', 'Forma de pagamento cadastrada com sucesso!');
    }

    /**
     * Exibir formulário de edição
     */
    public function edit(PaymentMethod $paymentMethod)
    {
        return view('payment-methods.edit', compact('paymentMethod'));
    }

    /**
     * Atualizar forma de pagamento
     */
    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:payment_methods,name,' . $paymentMethod->id,
            'is_active' => 'sometimes|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $paymentMethod->update($validated);
        return redirect()->route('payment-methods.index')->with('success', 'Forma de pagamento atualizada com sucesso!');
    }

    /**
     * Deletar forma de pagamento
     */
    public function destroy(PaymentMethod $paymentMethod)
    {
        if ($paymentMethod->sales()->exists()) {
            $paymentMethod->update(['is_active' => false]);

            return redirect()
                ->route('payment-methods.index')
                ->with('success', 'Forma de pagamento possui vendas vinculadas e foi desativada.');
        }

        $paymentMethod->delete();
        return redirect()->route('payment-methods.index')->with('success', 'Forma de pagamento deletada com sucesso!');
    }
}
