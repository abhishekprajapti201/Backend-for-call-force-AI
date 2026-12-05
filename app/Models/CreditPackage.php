<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CreditPackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'credits',
        'bonus_credits',
        'price',
        'currency',
        'status',
    ];

    protected $casts = [
        'credits' => 'integer',
        'bonus_credits' => 'integer',
        'price' => 'decimal:2',
    ];

    // Total credits received by the organization
    public function getTotalCreditsAttribute()
    {
        return $this->credits + $this->bonus_credits;
    }
}
