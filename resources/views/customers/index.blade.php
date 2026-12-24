@extends('layouts.app')

@section('title', 'Daftar Customer')

@section('content')
    <h1>Daftar Customer</h1>
    <a href="{{ route('customers.create') }}" role="button">+ Tambah Customer</a>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Keluar</th>
                <th>Kembali</th>
                <th>Dipegang</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($customers as $customer)
                @php($balance = (int) $customer->total_out - (int) $customer->total_in)
                <tr>
                    <td><a href="{{ route('customers.show', $customer) }}">{{ $customer->name }}</a></td>
                    <td>{{ $customer->phone ?? '-' }}</td>
                    <td>{{ $customer->address ?? '-' }}</td>
                    <td>{{ (int) $customer->total_out }}</td>
                    <td>{{ (int) $customer->total_in }}</td>
                    <td><strong>{{ $balance }}</strong></td>
                    <td>
                        <a href="{{ route('customers.edit', $customer) }}">Edit</a>
                        <form method="POST" action="{{ route('customers.destroy', $customer) }}"
                              style="display:inline" onsubmit="return confirm('Yakin hapus customer ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary outline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada customer.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
