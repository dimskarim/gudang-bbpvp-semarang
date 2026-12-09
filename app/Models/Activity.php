<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['kode', 'nama', 'jenis', 'kejuruan', 'tgl', 'lokasi', 'pj', 'nomor_sp', 'status'];

    public function materials()
    {
        return $this->hasMany(ActivityMaterial::class);
    }
}
