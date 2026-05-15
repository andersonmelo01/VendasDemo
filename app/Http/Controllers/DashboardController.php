<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Client;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Exibir dashboard inicial
     */
    public function index()
    {
        $completedSales = Sale::where('status', 'completed');
        $totalSales = (clone $completedSales)->count();
        $totalValue = (clone $completedSales)->sum('total_value');
        $totalProducts = Product::count();
        $totalClients = Client::count();
        $recentSales = Sale::with(['client', 'seller', 'paymentMethod'])
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard.index', [
            'totalSales' => $totalSales,
            'totalValue' => $totalValue,
            'totalProducts' => $totalProducts,
            'totalClients' => $totalClients,
            'recentSales' => $recentSales,
        ]);
    }
}
