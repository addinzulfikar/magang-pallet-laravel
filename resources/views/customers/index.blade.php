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
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->phone ?? '-' }}</td>
                    <td>{{ $customer->address ?? '-' }}</td>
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
                <tr><td colspan="4">Belum ada customer.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
