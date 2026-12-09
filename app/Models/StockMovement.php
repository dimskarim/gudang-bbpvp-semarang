<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $fillable = [
        'movement_date',
        'reference_code',
        'movement_type',
        'item_id',
        'location_id',
        'qty_in',
        'qty_out',
        'balance_after',
        'description',
        'actor_name',
    ];

    protected function casts(): array
    {
        return ['movement_date' => 'date'];
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
