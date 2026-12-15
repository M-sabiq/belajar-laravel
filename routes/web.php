<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesanController;

Route::get('/', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::redirect('/home', '/');

Route::get('/halo', function () {
    return view('halo');
});

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{id}', [MenuController::class, 'show'])->name('menu.show');

Route::get('/pesan', [PesanController::class, 'create'])->name('pesan.create');
Route::post('/pesan', [PesanController::class, 'store'])->name('pesan.store');
Route::get('/pesanan', [PesanController::class, 'index'])->name('pesanan.index');

Route::view('/kontak', 'kontak')->name('kontak');
Route::view('/tentang', 'tentang')->name('tentang');

Route::get('/profil', function () {
    $data = [
        'nama' => 'Bu Sari',
        'warung' => 'Warung Digital Bu Sari',
        'buka' => true,
        'jamBuka' => '07.00 - 21.00',
    ];
    return view('profil', $data);
});

Route::get('/daftar', function () {
    $menu = [
        ['nama' => 'Nasi Goreng', 'harga' => 15000, 'stok' => 8],
        ['nama' => 'Mie Ayam', 'harga' => 13000, 'stok' => 0],
        ['nama' => 'Es Teh', 'harga' => 4000, 'stok' => 25],
        ['nama' => 'Soto Ayam', 'harga' => 14000, 'stok' => 12],
        ['nama' => 'Bakso', 'harga' => 12000, 'stok' => 5],
        ['nama' => 'Es Jeruk', 'harga' => 5000, 'stok' => 20],
    ];
    return view('daftar', ['menu' => $menu]);
});