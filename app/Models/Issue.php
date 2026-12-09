<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    protected $fillable = [
        'code',
        'issue_date',
        'material_request_id',
        'activity_id',
        'nomor_sp',
        'bagian',
        'pihak_pertama_nama',
        'pihak_pertama_nip',
        'pihak_pertama_jabatan',
        'pihak_kedua_nama',
        'pihak_kedua_nip',
        'pihak_kedua_jabatan',
        'notes',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return ['issue_date' => 'date'];
    }

    public function materialRequest()
    {
        return $this->belongsTo(MaterialRequest::class);
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function items()
    {
        return $this->hasMany(IssueItem::class);
    }
}
