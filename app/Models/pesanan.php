<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $fillable = ['nama', 'email', 'telepon', 'menu', 'jumlah', 'metode', 'catatan'];
}