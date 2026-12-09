<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = ['kode', 'nama', 'simbol', 'status'];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
