@extends('layouts.app')

@section('title', 'Tentang')

@section('content')
<div class="row g-4">
 <div class="col-lg-8">
 @include('partials.header-halaman', ['judul' => 'Tentang Saya'])
 <p>Nama: Mas Lukman</p>
 <p>NIM: 25010240025</p>
 <p>Semester: Tiga</p>
 </div>
 <div class="col-lg-4">
 <div class="p-3 bg-white border rounded-3">
 <h5>Jam Buka</h5>
 <p class="mb-0">Setiap hari, 07.00 - 21.00</p>
 </div>
 </div>
</div>
@endsection