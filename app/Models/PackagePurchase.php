<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackagePurchase extends Model
{
    protected $fillable = [
        'organization_id',
        'credit_package_id',
        'amount',
        'currency',
        'credits',
        'bonus_credits',
        'status',
        'stripe_session_id',
        'stripe_payment_intent_id',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'credits' => 'integer',
        'bonus_credits' => 'integer',
        'paid_at' => 'datetime',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function package()
    {
        return $this->belongsTo(
            CreditPackage::class,
            'credit_package_id'
        );
    }
}