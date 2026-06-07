<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentSubmission;

class PaymentSubmissionController extends Controller
{
    public function index()
    {
        $submissions = PaymentSubmission::with([
            'shipment',
            'gateway'
        ])->latest()->get();
        return view(
            'submissions.index',
            compact('submissions')
        );
    }
    public function approve(PaymentSubmission $submission)
    {
        $submission->update([
            'status' => 'approved'
        ]);
        $submission->shipment->hold()->update([
            'payment_status' => 'approved'
        ]);
        $submission->shipment->update([
            'status' => 'payment_confirmed'
        ]);
        return back()->with(
            'success',
            'Payment approved successfully.'
        );
    }
    public function reject(PaymentSubmission $submission)
    {
        $submission->update([
            'status' => 'rejected'
        ]);
        return back()->with(
            'success',
            'Payment rejected.'
        );
    }
}