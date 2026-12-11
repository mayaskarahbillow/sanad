<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AidRequest extends Model
{
    protected $fillable = [
        'beneficiary_id',
        'project_id',
        'created_by',
        'reviewed_by',
        'title',
        'description',
        'request_date',
        'priority',
        'status',
        'rejection_reason',
        'reviewed_at',
        'notes',
        'submitted_by_user_id',
    ];

    protected $casts = [
        'request_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(Beneficiary::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'reviewed_by');
    }

    public function distribution()
{
    return $this->hasOne(Distribution::class);
}

public function submittedByUser(): BelongsTo
{
    return $this->belongsTo(
        User::class,
        'submitted_by_user_id'
    );
}

}