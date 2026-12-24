@extends('layouts.app')

@section('title', 'Tambah Customer')

@section('content')
    <h1>Tambah Customer</h1>
    <form method="POST" action="{{ route('customers.store') }}">
        @csrf
        @include('customers._form')
        <button type="submit">Simpan</button>
    </form>
@endsection
