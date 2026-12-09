<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipPlan extends Model
{
    protected $fillable = [
        'plan_name',
        'duration_days',
        'price',
        'description',
        'status',
    ];

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }
}
