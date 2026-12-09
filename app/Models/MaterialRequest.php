<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialRequest extends Model
{
    protected $fillable = [
        'code',
        'request_date',
        'jenis',
        'activity_id',
        'nomor_sp',
        'requester_name',
        'bagian',
        'keperluan',
        'status',
        'cancel_reason',
        'created_by',
    ];

    protected function casts(): array
    {
        return ['request_date' => 'date'];
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function items()
    {
        return $this->hasMany(MaterialRequestItem::class);
    }

    public function issues()
    {
        return $this->hasMany(Issue::class);
    }
}
