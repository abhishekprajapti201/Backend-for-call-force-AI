<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CallLog extends Model
{
    protected $fillable = [
        'organization_id',
        'agent_id',
        'call_id',
        'phone_number',
        'call_type',
        'status',
        'duration',
        'company_cost',
        'charged_amount',
        'profit',
        'called_at',
    ];

    protected $casts = [
        'duration' => 'integer',
        'company_cost' => 'decimal:2',
        'charged_amount' => 'decimal:2',
        'profit' => 'decimal:2',
        'called_at' => 'datetime',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }
}