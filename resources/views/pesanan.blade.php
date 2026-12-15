@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('content')
<h1 class="h3 mb-3">Daftar Pesanan Masuk</h1>

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Waktu</th>
                <th>Nama</th>
                <th>Telepon</th>
                <th>Menu</th>
                <th class="text-center">Jumlah</th>
                <th>Bayar</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarPesanan as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->telepon }}</td>
                <td>{{ $p->menu }}</td>
                <td class="text-center">{{ $p->jumlah }}</td>
                <td><span class="badge text-bg-secondary">{{ $p->metode }}</span></td>
                <td>{{ $p->catatan ?: '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center text-muted py-4">Belum ada pesanan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<a href="{{ route('pesan.create') }}" class="btn btn-danger">Buat Pesanan</a>
@endsection