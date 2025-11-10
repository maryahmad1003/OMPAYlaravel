<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Account extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'balance',
        'account_type',
        'status',
        'currency',
        'user_id',
        'merchant_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'sender_id', 'user_id')
            ->orWhere('receiver_id', $this->user_id);
    }
}