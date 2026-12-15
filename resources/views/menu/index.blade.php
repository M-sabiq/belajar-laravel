@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
<h1 class="h3 mb-4">Daftar Menu</h1>

<div class="row g-3">
    @foreach ($daftarMenu as $m)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
            @if ($m->gambar && file_exists(public_path('images/' . $m->gambar)))
                <img src="{{ asset('images/' . $m->gambar) }}" class="card-img-top"
                     alt="{{ $m->nama }}" style="height:180px;object-fit:cover;">
            @else
                <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted"
                     style="height:180px;">Tanpa gambar</div>
            @endif
            <div class="card-body d-flex flex-column">
                <h5 class="card-title d-flex justify-content-between align-items-start">
                    {{ $m->nama }}
                    @if ($m->tersedia)
                        <span class="badge text-bg-success">Tersedia</span>
                    @else
                        <span class="badge text-bg-danger">Habis</span>
                    @endif
                </h5>
                <p class="card-text text-muted">{{ $m->deskripsi }}</p>
                <p class="fw-bold mt-auto mb-2">Rp {{ number_format($m->harga, 0, ',', '.') }}</p>
                <a href="{{ route('menu.show', $m->id) }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="table-responsive mt-4">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Menu</th>
                <th>Status</th>
                <th class="text-end">Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftarMenu as $m)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $m->nama }}</td>
                <td>{{ $m->tersedia ? 'Tersedia' : 'Habis' }}</td>
                <td class="text-end">Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection