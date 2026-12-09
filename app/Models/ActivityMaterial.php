<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityMaterial extends Model
{
    protected $fillable = [
        'activity_id',
        'item_id',
        'planned_qty',
        'used_qty',
        'sisa_baik',
        'sisa_rusak',
        'sisa_usang',
        'ket',
        'recorded_at',
        'kajur_name',
        'bmn_operator_name',
    ];

    protected function casts(): array
    {
        return ['recorded_at' => 'date'];
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
