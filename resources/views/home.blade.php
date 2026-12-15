@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold">Warung Digital Bu Sari</h1>
    <p class="lead text-secondary">Makanan rumahan, harga bersahabat.</p>
    <p class="text-muted mb-4">
        Warung Digital Bu Sari menyajikan masakan rumahan dengan bumbu pilihan.
        Lihat menu, lalu pesan langsung lewat website. Buka setiap hari 07.00 - 21.00 WIB.
    </p>
    <a href="{{ route('menu.index') }}" class="btn btn-danger btn-lg">Lihat Menu</a>
    <a href="{{ route('pesan.create') }}" class="btn btn-outline-danger btn-lg">Pesan Sekarang</a>
</section>

<h2 class="h4 text-white mb-3">Menu Unggulan</h2>
<div class="row g-3">
    @foreach ($menuUnggulan as $m)
    <div class="col-12 col-md-4">
        <div class="card h-100 shadow-sm">
            @if ($m->gambar && file_exists(public_path('images/' . $m->gambar)))
                <img src="{{ asset('images/' . $m->gambar) }}" class="card-img-top"
                     alt="{{ $m->nama }}" style="height:180px;object-fit:cover;">
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $m->nama }}
                    @if ($m->tersedia)
                        <span class="badge text-bg-success">Tersedia</span>
                    @else
                        <span class="badge text-bg-danger">Habis</span>
                    @endif
                </h5>
                <p class="card-text text-muted">{{ $m->deskripsi }}</p>
                <p class="fw-bold mb-2">Rp {{ number_format($m->harga, 0, ',', '.') }}</p>
                <a href="{{ route('menu.show', $m->id) }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection

@push('styles')
    <style>
        body.bg-light { background-color: #13163e !important; }
    </style>
@endpush