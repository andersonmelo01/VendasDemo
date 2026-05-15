<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use Illuminate\Http\RedirectResponse;

class InstallmentController extends Controller
{
    /**
     * Dar baixa em uma parcela.
     */
    public function markAsPaid(Installment $installment): RedirectResponse
    {
        if ($installment->sale?->status === 'cancelled') {
            return back()->withErrors(['error' => 'Não é possível dar baixa em parcelas de uma venda cancelada.']);
        }

        if ($installment->status !== 'paid') {
            $installment->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);
        }

        return back()->with('success', 'Baixa registrada com sucesso!');
    }
}
