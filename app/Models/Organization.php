<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{


    protected $fillable = [
        'name',
        'email',
        'phone',
        'contact_person',
        'status',
        'sms_enabled',
        'call_transfer_enabled',
        'caller_memory_enabled',
        'address',
    ];

    protected function casts(): array
    {
        return [
            'sms_enabled' => 'boolean',
            'call_transfer_enabled' => 'boolean',
            'caller_memory_enabled' => 'boolean',
        ];
    }


    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function agents()
    {
        return $this->hasMany(Agent::class);
    }
}
