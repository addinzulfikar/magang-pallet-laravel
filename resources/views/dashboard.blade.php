@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <div class="grid">
        <article>
            <small>Jumlah Customer</small>
            <h2>{{ $customerCount }}</h2>
        </article>
        <article>
            <small>Total Palet Keluar</small>
            <h2>{{ $totalOut }}</h2>
        </article>
        <article>
            <small>Total Palet Kembali</small>
            <h2>{{ $totalIn }}</h2>
        </article>
        <article>
            <small>Masih di Customer</small>
            <h2>{{ $outstanding }}</h2>
        </article>
    </div>

    <h3>5 Transaksi Terakhir</h3>
    <table>
        <thead>
            <tr><th>Tanggal</th><th>Customer</th><th>Jenis</th><th>Jumlah</th></tr>
        </thead>
        <tbody>
            @forelse ($latestTransactions as $trx)
                <tr>
                    <td>{{ $trx->transaction_date->format('d M Y') }}</td>
                    <td>{{ $trx->customer->name }}</td>
                    <td>{{ $trx->type === 'out' ? 'Keluar' : 'Kembali' }}</td>
                    <td>{{ $trx->quantity }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
