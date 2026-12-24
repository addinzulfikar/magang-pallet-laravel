@extends('layouts.app')

@section('title', $customer->name)

@section('content')
    <h1>{{ $customer->name }}</h1>
    <p>
        Telepon: {{ $customer->phone ?? '-' }}<br>
        Alamat: {{ $customer->address ?? '-' }}
    </p>

    <article>
        <h2 style="margin:0">Sedang memegang: {{ $balance }} palet</h2>
    </article>

    <a href="{{ route('transactions.create', ['customer_id' => $customer->id]) }}" role="button">
        + Catat Transaksi untuk Customer Ini
    </a>

    <h3>Riwayat Transaksi</h3>
    <table>
        <thead>
            <tr><th>Tanggal</th><th>Jenis</th><th>Jumlah</th><th>Catatan</th></tr>
        </thead>
        <tbody>
            @forelse ($transactions as $trx)
                <tr>
                    <td>{{ $trx->transaction_date->format('d M Y') }}</td>
                    <td>{{ $trx->type === 'out' ? 'Keluar' : 'Kembali' }}</td>
                    <td>{{ $trx->quantity }}</td>
                    <td>{{ $trx->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
