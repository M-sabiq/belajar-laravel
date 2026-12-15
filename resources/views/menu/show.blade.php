@extends('layouts.app')

@section('title', $menu->nama)

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/menu') }}">Daftar Menu</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $menu->nama }}</li>
    </ol>
</nav>

<div class="card shadow-sm">
    <div class="row g-0">
        <div class="col-md-5">
            @if ($menu->gambar && file_exists(public_path('images/' . $menu->gambar)))
                <img src="{{ asset('images/' . $menu->gambar) }}" class="img-fluid rounded-start w-100"
                     alt="{{ $menu->nama }}" style="height:100%;max-height:360px;object-fit:cover;">
            @else
                <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted h-100"
                     style="min-height:240px;">Tanpa gambar</div>
            @endif
        </div>
        <div class="col-md-7">
            <div class="card-body">
                <h1 class="h3">{{ $menu->nama }}</h1>
                @if ($menu->tersedia)
                    <span class="badge text-bg-success">Tersedia</span>
                @else
                    <span class="badge text-bg-danger">Sedang Habis</span>
                @endif
                <p class="fs-4 fw-bold mt-3">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                <p class="text-muted">{{ $menu->deskripsi }}</p>

                @if ($menu->tersedia)
                    <a href="{{ url('/pesan') }}" class="btn btn-primary">Pesan Sekarang</a>
                @else
                    <div class="alert alert-warning">Menu ini sedang habis. Silakan pilih menu lain.</div>
                @endif
                <a href="{{ url('/menu') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection