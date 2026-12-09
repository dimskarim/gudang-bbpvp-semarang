<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialRequestItem extends Model
{
    protected $fillable = ['material_request_id', 'item_id', 'requested_qty', 'fulfilled_qty', 'ket'];

    public function request()
    {
        return $this->belongsTo(MaterialRequest::class, 'material_request_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function remainingQty(): int
    {
        return max(0, (int) $this->requested_qty - (int) $this->fulfilled_qty);
    }
}
