<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    protected $fillable = [
        'name',
        'wallet_address',
        'qr_code',
        'status',
    ];
    public function holds()
{
    return $this->hasMany(Hold::class, 'gateway_id');
}
}