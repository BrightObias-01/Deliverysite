<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\PaymentSubmission;
use Illuminate\Http\Request;

class PaymentSubmissionController extends Controller
{
    public function store(Request $request, Shipment $shipment)
    {
        $proof = $request->file('proof_image')
            ->store('payments', 'public');

        PaymentSubmission::create([
            'shipment_id' => $shipment->id,
            'gateway_id' => $shipment->hold->gateway_id,
            'amount' => $shipment->hold->amount,
            'transaction_hash' => $request->transaction_hash,
            'proof_image' => $proof,
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Payment proof submitted successfully.'
        );
    }
}