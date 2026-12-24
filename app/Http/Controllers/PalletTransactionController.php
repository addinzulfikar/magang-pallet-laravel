<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\PalletTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PalletTransactionController extends Controller
{
    public function index(): View
    {
        $transactions = PalletTransaction::with('customer')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    public function create(Request $request): View
    {
        $customers = Customer::orderBy('name')->get();
        $selectedCustomerId = $request->query('customer_id');

        return view('transactions.create', compact('customers', 'selectedCustomerId'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Aturan A-D: validasi format
        $data = $request->validate([
            'customer_id' => ['required', 'integer', 'exists:customers,id'],
            'type' => ['required', Rule::in(['out', 'in'])],
            'quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'transaction_date' => ['required', 'date', 'before_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        // Aturan E: palet kembali tidak boleh melebihi yang dipegang
        if ($data['type'] === 'in') {
            $balance = Customer::findOrFail($data['customer_id'])->palletBalance();

            if ($data['quantity'] > $balance) {
                return back()
                    ->withInput()
                    ->withErrors(['quantity' => "Customer ini hanya sedang memegang {$balance} palet."]);
            }
        }

        PalletTransaction::create($data);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dicatat.');
    }

    public function destroy(PalletTransaction $transaction): RedirectResponse
    {
        // Aturan F: menghapus transaksi keluar tidak boleh membuat saldo minus
        if ($transaction->type === 'out') {
            $balanceAfter = $transaction->customer->palletBalance() - $transaction->quantity;

            if ($balanceAfter < 0) {
                return back()->with('error', 'Tidak bisa dihapus: saldo palet customer akan menjadi minus.');
            }
        }

        $transaction->delete();

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }
}
