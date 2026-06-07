@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow rounded-xl p-6">
        <h1 class="text-2xl font-bold mb-6">
            Place Shipment On Hold
        </h1>
        <p class="mb-6 text-gray-500">
            {{ $shipment->tracking_no }}
        </p>
        <form action="{{ route('holds.store', $shipment->id) }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block mb-2">
                    Hold Reason
                </label>
                <textarea
                    name="reason"
                    rows="4"
                    class="w-full border rounded-lg px-4 py-3"
                    required></textarea>
            </div>
            <div class="mb-6">
                <label class="block mb-2">
                    Amount Due
                </label>

                <div class="mb-6">

           <label class="block mb-2">
            Payment Gateway
           </label>
             <select
                  name="gateway_id"
                  class="w-full border rounded-lg px-4 py-3"
                  required>
                  <option value="">
                    Select Gateway
                 </option> 

              @foreach($gateways as $gateway)

            <option value="{{ $gateway->id }}">
                {{ $gateway->name }}
            </option>
                 @endforeach
            </select>

        </div>
                <input
                    type="number"
                    step="0.01"
                    name="amount"
                    class="w-full border rounded-lg px-4 py-3"
                    required>
            </div>
            <button
                class="bg-red-600 hover:bg-red-700 text-white px-5 py-3 rounded-lg">
                Place On Hold
            </button>
        </form>
    </div>

</div>

@endsection