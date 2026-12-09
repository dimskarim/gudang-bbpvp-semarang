<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IssueItem extends Model
{
    protected $fillable = ['issue_id', 'material_request_item_id', 'item_id', 'qty', 'ket'];

    public function issue()
    {
        return $this->belongsTo(Issue::class);
    }

    public function requestItem()
    {
        return $this->belongsTo(MaterialRequestItem::class, 'material_request_item_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
