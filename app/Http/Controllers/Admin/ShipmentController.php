<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::latest()->get();
        return view('shipments.index', compact('shipments'));
    }
    public function create()
    {
        return view('shipments.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'sender_name' => 'required',
            'receiver_name' => 'required',
            'origin' => 'required',
            'destination' => 'required',
        ]);
        Shipment::create([
            'tracking_no' => 'TRK' . rand(100000, 999999),
            'sender_name' => $request->sender_name,
            'receiver_name' => $request->receiver_name,
            'receiver_email' => $request->receiver_email,
            'receiver_phone' => $request->receiver_phone,
            'origin' => $request->origin,
            'destination' => $request->destination,
            'current_location' => $request->current_location,
            'weight' => $request->weight,
            'delivery_date' => $request->delivery_date,
            'status' => 'created',
        ]);
        return redirect()
            ->route('shipments.index')
            ->with('success', 'Shipment created successfully');
    }
}