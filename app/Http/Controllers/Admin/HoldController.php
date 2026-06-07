<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\Hold;
use Illuminate\Http\Request;
use App\Models\PaymentGateway;

class HoldController extends Controller
{
    public function create(Shipment $shipment)
    {
    $gateways = PaymentGateway::where('status', true)->get();
    return view(
        'holds.create',
        compact('shipment', 'gateways')
    );
    }
    public function store(Request $request, Shipment $shipment)
    {
        Hold::create([
    'shipment_id' => $shipment->id,
    'gateway_id' => $request->gateway_id,
    'reason' => $request->reason,
    'amount' => $request->amount,
    'payment_status' => 'pending',
     ]);
        $shipment->update([
            'status' => 'on_hold'
        ]);

        return redirect()
            ->route('shipments.index')
            ->with('success', 'Shipment placed on hold.');
    }
}