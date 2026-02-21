<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'expense_id',
        'message',
        'severity',
    ];

    public function expense()
    {
        return $this->belongsTo(Expense::class);
    }
}
