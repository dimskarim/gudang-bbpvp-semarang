<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['kode', 'nama', 'kontak', 'telp', 'email', 'alamat', 'ket', 'status'];

    public function receipts()
    {
        return $this->hasMany(Receipt::class);
    }
}
