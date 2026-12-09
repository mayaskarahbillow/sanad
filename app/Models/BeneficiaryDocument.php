<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BeneficiaryDocument extends Model
{
    protected $fillable = [
        'beneficiary_id',
        'uploaded_by',
        'title',
        'document_type',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
        'notes',
    ];

    protected $hidden = [
        'file_path',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'uploaded_by');
    }
}