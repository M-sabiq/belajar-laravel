@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<h1 class="h3 mb-4">Hubungi Kami</h1>

<div class="row g-3">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Informasi Kontak</h5>
                <p class="mb-1"><strong>WhatsApp:</strong> 0812-5432-7899</p>
                <p class="mb-1"><strong>Email:</strong> warung123@gmail.com</p>
                <p class="mb-3"><strong>Alamat:</strong> Jl. Raya Serang No. 12, Kota Serang, Banten</p>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                        data-bs-target="#modalSyarat">Syarat dan Ketentuan</button>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title">Jam Operasional</h5>
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr><td>Senin - Jumat</td><td class="text-end">07.00 - 21.00</td></tr>
                        <tr><td>Sabtu</td><td class="text-end">07.00 - 22.00</td></tr>
                        <tr><td>Minggu</td><td class="text-end">08.00 - 20.00</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSyarat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Syarat dan Ketentuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Pesanan diproses setelah konfirmasi. Gratis ongkir untuk jarak sampai 3 km.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection