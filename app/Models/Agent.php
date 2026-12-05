<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Agent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'organization_id',
        'name',
        'phone_number',
        'voice',
        'languages',
        'call_direction',
        'connection_type',
        'transfer_enabled',
        'transfer_number',
        'status',
    ];

    protected $casts = [
        'languages' => 'array',
        'transfer_enabled' => 'boolean',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }
}