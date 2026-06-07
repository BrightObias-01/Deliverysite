<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $fillable = [
        'tracking_no',
        'sender_name',
        'receiver_name',
        'receiver_email',
        'receiver_phone',
        'origin',
        'destination',
        'current_location',
        'weight',
        'delivery_date',
        'status',
    ];

    public function histories()
{
    return $this->hasMany(ShipmentHistory::class);
}
public function hold()
{
    return $this->hasOne(Hold::class);
}
public function paymentSubmissions()
{
    return $this->hasMany(PaymentSubmission::class);
}
}