<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSubmission extends Model
{
    protected $fillable = [
        'shipment_id',
        'gateway_id',
        'amount',
        'transaction_hash',
        'proof_image',
        'status',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function gateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }
}