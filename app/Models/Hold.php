<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hold extends Model
{
    protected $fillable = [
        'shipment_id',
        'gateway_id',
        'reason',
        'amount',
        'payment_status',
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
