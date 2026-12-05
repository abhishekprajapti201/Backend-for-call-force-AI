<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignContact extends Model
{
    protected $fillable = [
        'campaign_id',
        'phone_number',
        'status',
        'duration',
        'company_cost',
        'charged_amount',
        'result',
        'called_at',
    ];

    protected $casts = [
        'duration' => 'integer',
        'company_cost' => 'decimal:2',
        'charged_amount' => 'decimal:2',
        'called_at' => 'datetime',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }
}
