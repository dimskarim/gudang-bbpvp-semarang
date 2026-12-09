<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $fillable = [
        'code',
        'nomor_sp',
        'order_date',
        'receipt_date',
        'pekerjaan',
        'supplier_id',
        'location_id',
        'bagian',
        'receiver_name',
        'notes',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'receipt_date' => 'date',
        ];
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function items()
    {
        return $this->hasMany(ReceiptItem::class);
    }
}
