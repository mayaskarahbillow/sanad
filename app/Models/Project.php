<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Project extends Model
{
    protected $fillable = [
        'project_category_id',
        'name_ar',
        'name_en',
        'description',
        'location',
        'budget',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'budget' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }
            public function admins(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
        {
            return $this->belongsToMany(
                Admin::class,
                'admin_project',
                'project_id',
                'admin_id'
            )->withTimestamps();
        }
                    public function aidRequests(): \Illuminate\Database\Eloquent\Relations\HasMany
            {
                return $this->hasMany(AidRequest::class);
            }
}