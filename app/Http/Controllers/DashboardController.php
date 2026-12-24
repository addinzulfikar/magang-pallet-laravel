<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PalletTransaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalOut = (int) PalletTransaction::where('type', 'out')->sum('quantity');
        $totalIn = (int) PalletTransaction::where('type', 'in')->sum('quantity');

        $latestTransactions = PalletTransaction::with('customer')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'customerCount' => Customer::count(),
            'totalOut' => $totalOut,
            'totalIn' => $totalIn,
            'outstanding' => $totalOut - $totalIn,
            'latestTransactions' => $latestTransactions,
        ]);
    }
}
