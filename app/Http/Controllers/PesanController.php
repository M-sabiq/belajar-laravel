<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PesanController extends Controller
{
    private function daftarMenu()
    {
        return Menu::where('tersedia', true)->orderBy('id')->pluck('nama');
    }

    public function create()
    {
        return view('pesan', ['daftarMenu' => $this->daftarMenu()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'    => ['required', 'string', 'min:3', 'max:50'],
            'email'   => ['required', 'email'],
            'telepon' => ['required', 'numeric', 'digits_between:10,13'],
            'menu'    => ['required', Rule::in($this->daftarMenu()->all())],
            'jumlah'  => ['required', 'integer', 'min:1', 'max:20'],
            'metode'  => ['required', 'in:Tunai,Transfer,QRIS'],
            'catatan' => ['nullable', 'string', 'max:200'],
        ], [
            'nama.required'          => 'Nama wajib diisi, ya.',
            'nama.min'               => 'Nama minimal :min huruf.',
            'nama.max'               => 'Nama maksimal :max huruf.',

            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email belum benar.',

            'telepon.required'       => 'Nomor telepon wajib diisi.',
            'telepon.numeric'        => 'Nomor telepon harus berupa angka.',
            'telepon.digits_between' => 'Nomor telepon harus 10 sampai 13 digit.',

            'menu.required'          => 'Menu wajib dipilih.',
            'menu.in'                => 'Menu yang dipilih tidak tersedia.',

            'jumlah.required'        => 'Jumlah pesanan wajib diisi.',
            'jumlah.integer'         => 'Jumlah harus berupa angka.',
            'jumlah.min'             => 'Minimal pesanan :min porsi.',
            'jumlah.max'             => 'Maksimal :max porsi per pesanan.',

            'metode.required'        => 'Pilih metode pembayaran.',
            'metode.in'              => 'Metode pembayaran tidak tersedia.',
        ]);

        Pesanan::create($validated); // simpan ke database

        return redirect()->route('pesan.create')->with('success',
            "Terima kasih, {$validated['nama']}! Pesanan "
            . "{$validated['jumlah']} porsi {$validated['menu']} sudah kami simpan.");
    }

    public function index()
    {
        return view('pesanan', ['daftarPesanan' => Pesanan::latest()->get()]);
    }
}