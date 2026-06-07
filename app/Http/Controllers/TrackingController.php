<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function search()
    {
        return view('tracking.search');
    }
    public function result(Request $request)
    {
   $shipment = Shipment::with([
      'histories',
      'hold.gateway'
  ])
    ->where('tracking_no', $request->tracking_no)
    ->first();
        return view('tracking.result', compact('shipment'));
    }
}