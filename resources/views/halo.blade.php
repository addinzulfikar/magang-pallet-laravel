@extends('layouts.app')

@section('title', 'Halo')

@section('content')
    <h1>Halo, {{ $nama }}</h1>
    <p>Sekarang jam {{ $jam }}</p>
@endsection
