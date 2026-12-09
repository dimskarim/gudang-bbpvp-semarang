<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'doc_type',
        'process_type',
        'process_label',
        'title',
        'reference_code',
        'nomor_sp',
        'status',
        'file_name',
        'file_path',
        'uploaded_by',
        'uploaded_at',
        'notes',
    ];

    protected function casts(): array
    {
        return ['uploaded_at' => 'date'];
    }
}
