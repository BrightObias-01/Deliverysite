<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentHistory;
use Illuminate\Http\Request;

class ShipmentHistoryController extends Controller
{
    public function index(Shipment $shipment)
    {
        $histories = $shipment->histories()
            ->latest()
            ->get();
        return view(
            'histories.index',
            compact('shipment', 'histories')
        );
    }
    public function store(Request $request, Shipment $shipment)
    {
        ShipmentHistory::create([
            'shipment_id' => $shipment->id,
            'status' => $request->status,
            'location' => $request->location,
            'remark' => $request->remark,
        ]);
        $shipment->update([
            'status' => $request->status,
            'current_location' => $request->location,
        ]);
        return back()->with(
            'success',
            'Tracking update added successfully.'
        );
    }
}