<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ComplianceRule extends Model
{
    protected $fillable = [
        'company_id',
        'rule_type',
        'threshold',
        'is_active',
        'forbidden_days',
    ];

    protected $casts = [
        'forbidden_days' => 'array',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
