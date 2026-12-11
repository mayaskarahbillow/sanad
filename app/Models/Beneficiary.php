<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Beneficiary extends Model
{
    protected $fillable = [
        'full_name',
        'national_id',
        'gender',
        'birth_date',
        'phone',
        'address',
        'marital_status',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'is_active' => 'boolean',
    ];
            public function familyMembers(): \Illuminate\Database\Eloquent\Relations\HasMany
        {
            return $this->hasMany(FamilyMember::class);
        }
                    public function documents(): \Illuminate\Database\Eloquent\Relations\HasMany
            {
                return $this->hasMany(BeneficiaryDocument::class);
            }
            public function aidRequests(): \Illuminate\Database\Eloquent\Relations\HasMany
                    {
                        return $this->hasMany(AidRequest::class);
                    }
            public function user()
{
    return $this->belongsTo(User::class);
}
}