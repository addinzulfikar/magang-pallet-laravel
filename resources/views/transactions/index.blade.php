@extends('layouts.app')

@section('title', 'Transaksi Palet')

@section('content')
    <h1>Transaksi Palet</h1>
    <a href="{{ route('transactions.create') }}" role="button">+ Catat Transaksi</a>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Catatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $trx)
                <tr>
                    <td>{{ $trx->transaction_date->format('d M Y') }}</td>
                    <td>{{ $trx->customer->name }}</td>
                    <td>{{ $trx->type === 'out' ? 'Keluar' : 'Kembali' }}</td>
                    <td>{{ $trx->quantity }}</td>
                    <td>{{ $trx->notes ?? '-' }}</td>
                    <td>
                        <form method="POST" action="{{ route('transactions.destroy', $trx) }}"
                              style="display:inline" onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary outline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
