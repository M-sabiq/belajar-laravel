@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold">Warung Digital Mas Lukman</h1>
    <p class="lead text-secondary">Makanan rumahan, harga bersahabat.</p>
    <a href="{{ route('menu.index') }}" class="btn btn-danger btn-lg">Lihat Menu</a>
</section>

<div class="row g-3">
    @foreach (['Nasi Goreng', 'Mie Ayam', 'Es Teh', 'Soto Ayam', 'Bakso', 'Es Jeruk'] as $nama)
    <div class="col-6 col-md-4 col-xl-3">
        <div class="p-4 bg-white border rounded-3 h-100">
            <h5 class="mb-1">{{ $nama }}</h5>
            <small class="text-body-secondary">Menu andalan hari ini</small>
        </div>
    </div>
    @endforeach
</div>
@endsection

@push('styles')
    <style>
        body.bg-light { background-color: #1624e8 !important; }
    </style>
@endpush