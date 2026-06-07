@extends('layouts.public')

@section('content')

@if(!$shipment)

<div class="max-w-2xl mx-auto">
    <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-lg">
        Tracking number not found.
    </div>
</div>

@else

<div class="max-w-5xl mx-auto px-4 md:px-0">

    {{-- HOLD NOTICE --}}
    @if($shipment->status === 'on_hold' && $shipment->hold)

    <div class="bg-red-50 border border-red-300 rounded-xl p-6 mb-6">
        <h2 class="text-xl font-bold text-red-700 mb-4">
            ⚠ Shipment On Hold
        </h2>
        <div class="space-y-3">
            <div>
                <strong>Reason:</strong>
                {{ $shipment->hold->reason }}
            </div>
            <div>
                <strong>Amount Due:</strong>
                ${{ number_format($shipment->hold->amount, 2) }}
            </div>

            @if($shipment->hold->gateway)

            <div>
                <strong>Payment Gateway:</strong>
                {{ $shipment->hold->gateway->name }}
            </div>
            <div>
                <strong>Wallet Address:</strong>
                <div class="bg-white border p-3 rounded-lg mt-2 break-all">
                    {{ $shipment->hold->gateway->wallet_address }}
                </div>
            </div>
            <form
    action="{{ route('payment.submit', $shipment->id) }}"
    method="POST"
    enctype="multipart/form-data"
    class="mt-6">

    @csrf

    <div class="mb-4">
        <label class="block mb-2">
            Transaction Hash
        </label>
        <input
            type="text"
            name="transaction_hash"
            class="w-full border rounded-lg px-4 py-3"
            required>

    </div>
    <div class="mb-4">
        <label class="block mb-2">
            Payment Screenshot
        </label>
        <input
            type="file"
            name="proof_image"
            class="w-full border rounded-lg px-4 py-3"
            required>
    </div>
    <button
        type="submit"
        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
        Submit Payment Proof
    </button>
</form>

            @endif

            <div>
                <strong>Payment Status:</strong>
                <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700">
                    {{ ucfirst($shipment->hold->payment_status) }}
                </span>
            </div>
        </div>
    </div>

    @endif

    {{-- SHIPMENT DETAILS --}}
    <div class="bg-white shadow rounded-xl p-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold">
                    Shipment Tracking
                </h1>
                <p class="text-gray-500">
                    {{ $shipment->tracking_no }}
                </p>
            </div>
            
            @php
    $badgeClass = match($shipment->status) {
        'on_hold' => 'bg-red-100 text-red-700',
        'delivered' => 'bg-green-100 text-green-700',
        'in_transit' => 'bg-blue-100 text-blue-700',
        'processing' => 'bg-yellow-100 text-yellow-700',
        'payment_confirmed' => 'bg-emerald-100 text-emerald-700',
        default => 'bg-gray-100 text-gray-700',
    };
@endphp

<span class="px-4 py-2 rounded-full {{ $badgeClass }}">
    {{ str_replace('_', ' ', ucfirst($shipment->status)) }}
</span>
        </div>
        <div class="grid md:grid-cols-2 gap-6">
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold mb-2">
                    Sender Information
                </h3>
                <p>{{ $shipment->sender_name }}</p>
            </div>
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold mb-2">
                    Receiver Information
                </h3>
                <p>{{ $shipment->receiver_name }}</p>
            </div>
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold mb-2">
                    Origin
                </h3>
                <p>{{ $shipment->origin }}</p>
            </div>
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold mb-2">
                    Destination
                </h3>
                <p>{{ $shipment->destination }}</p>
            </div>
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold mb-2">
                    Current Location
                </h3>
                <p>{{ $shipment->current_location }}</p>
            </div>
            <div class="border rounded-lg p-4">
                <h3 class="font-semibold mb-2">
                    Estimated Delivery
                </h3>
                <p>
                    {{ $shipment->delivery_date ?? 'Not Available' }}
                </p>
            </div>
        </div>
    </div>
    <div class="bg-white shadow rounded-xl p-5 md:p-6 mt-6">
    <h2 class="text-xl font-semibold mb-4">
        Live Shipment Location
    </h2>
    <div
        id="map"
        class="w-full h-[400px] rounded-lg">
    </div>
</div>

    {{-- TRACKING HISTORY --}}
    <div class="bg-white shadow rounded-xl p-6 mt-6">
        <h2 class="text-xl font-semibold mb-6">
            Tracking History
        </h2>

        @forelse($shipment->histories->sortByDesc('created_at') as $history)

        <div class="flex gap-4 mb-6">
            <div class="w-4 h-4 mt-2 rounded-full bg-blue-600"></div>
            <div>
                <h3 class="font-semibold">
                    {{ str_replace('_', ' ', ucfirst($history->status)) }}
                </h3>

                @if($history->location)

                <p class="text-gray-600">
                    {{ $history->location }}
                </p>

                @endif

                @if($history->remark)

                <p class="text-gray-500 text-sm">
                    {{ $history->remark }}
                </p>

                @endif

                <p class="text-xs text-gray-400 mt-1">
                    {{ $history->created_at->format('d M Y h:i A') }}
                </p>
            </div>
        </div>

        @empty

        <p class="text-gray-500">
            No tracking updates available.
        </p>

        @endforelse

    </div>

</div>

@endif

@if($shipment->latitude && $shipment->longitude)

<script>

document.addEventListener('DOMContentLoaded', function(){

    let lat = {{ $shipment->latitude }};
    let lng = {{ $shipment->longitude }};

    let map = L.map('map').setView(
        [lat, lng],
        8
    );

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '&copy; OpenStreetMap'
        }
    ).addTo(map);

    L.marker([lat,lng])
        .addTo(map)
        .bindPopup(
            '{{ $shipment->current_location }}'
        )
        .openPopup();

});

</script>

@endif

@endsection