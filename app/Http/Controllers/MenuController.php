<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        return view('menu.index', ['daftarMenu' => Menu::orderBy('id')->get()]);
    }

    public function show(int $id)
    {
        $menu = Menu::findOrFail($id); // otomatis 404 jika tidak ada

        return view('menu.show', compact('menu'));
    }
}