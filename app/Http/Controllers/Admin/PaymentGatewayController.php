<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;

class PaymentGatewayController extends Controller
{
    public function index()
    {
        $gateways = PaymentGateway::latest()->get();
        return view('gateways.index', compact('gateways'));
    }

    public function create()
    {
        return view('gateways.create');
    }
    public function store(Request $request)
    {
        PaymentGateway::create([
            'name' => $request->name,
            'wallet_address' => $request->wallet_address,
            'status' => true,
        ]);
        return redirect()
            ->route('gateways.index')
            ->with('success', 'Gateway created successfully.');
    }
}