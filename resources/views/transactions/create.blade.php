@extends('layouts.app')

@section('title', 'Catat Transaksi')

@section('content')
    <h1>Catat Transaksi Palet</h1>

    <form method="POST" action="{{ route('transactions.store') }}">
        @csrf

        <label>
            Customer *
            <select name="customer_id" @error('customer_id') aria-invalid="true" @enderror>
                <option value="">-- pilih customer --</option>
                @foreach ($customers as $customer)
                    <option value="{{ $customer->id }}"
                        @selected(old('customer_id', $selectedCustomerId) == $customer->id)>
                        {{ $customer->name }}
                    </option>
                @endforeach
            </select>
            @error('customer_id') <small>{{ $message }}</small> @enderror
        </label>

        <label>
            Jenis *
            <select name="type" @error('type') aria-invalid="true" @enderror>
                <option value="out" @selected(old('type') === 'out')>Keluar (dipinjam customer)</option>
                <option value="in"  @selected(old('type') === 'in')>Kembali (dikembalikan customer)</option>
            </select>
            @error('type') <small>{{ $message }}</small> @enderror
        </label>

        <label>
            Jumlah palet *
            <input type="number" name="quantity" min="1" value="{{ old('quantity') }}"
                   @error('quantity') aria-invalid="true" @enderror>
            @error('quantity') <small>{{ $message }}</small> @enderror
        </label>

        <label>
            Tanggal *
            <input type="date" name="transaction_date"
                   value="{{ old('transaction_date', now()->toDateString()) }}"
                   @error('transaction_date') aria-invalid="true" @enderror>
            @error('transaction_date') <small>{{ $message }}</small> @enderror
        </label>

        <label>
            Catatan
            <textarea name="notes">{{ old('notes') }}</textarea>
            @error('notes') <small>{{ $message }}</small> @enderror
        </label>

        <button type="submit">Simpan</button>
    </form>
@endsection
