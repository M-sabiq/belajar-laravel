<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'menuUnggulan' => Menu::where('unggulan', true)->orderBy('id')->get(),
        ]);
    }
}