@extends('layouts.admin')

@section('content')

<div class="max-w-6xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold">
            Tracking Updates
        </h1>
        <p class="text-gray-500">
            {{ $shipment->tracking_no }}
        </p>
    </div>
    <div class="grid md:grid-cols-2 gap-6">
        <!-- Add Update Form -->
        <div class="bg-white shadow rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">
                Add Tracking Update
            </h2>
            <form action="{{ route('histories.store', $shipment->id) }}" method="POST">

                @csrf

                <div class="mb-4">
                    <label class="block mb-2">
                        Status
                    </label>
                    <select
                        name="status"
                        class="w-full border rounded-lg px-4 py-3">
                        <option value="created">Created</option>
                        <option value="picked_up">Picked Up</option>
                        <option value="processing">Processing</option>
                        <option value="in_transit">In Transit</option>
                        <option value="arrived_hub">Arrived Hub</option>
                        <option value="out_for_delivery">Out For Delivery</option>
                        <option value="delivered">Delivered</option>

                    </select>
                </div>
                <div class="mb-4">
                    <label class="block mb-2">
                        Location
                    </label>
                    <input
                        type="text"
                        name="location"
                        class="w-full border rounded-lg px-4 py-3">

                </div>
                <div class="mb-4">
                    <label class="block mb-2">
                        Remark
                    </label>
                    <textarea
                        name="remark"
                        rows="4"
                        class="w-full border rounded-lg px-4 py-3"></textarea>

                </div>
                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">

                    Add Update

                </button>
            </form>
        </div>
        <!-- Existing Updates -->
        <div class="bg-white shadow rounded-xl p-6">
            <h2 class="text-lg font-semibold mb-4">
                Tracking History
            </h2>

            @forelse($histories as $history)

                <div class="border-l-4 border-blue-600 pl-4 mb-6">
                    <h3 class="font-semibold">
                        {{ str_replace('_', ' ', ucfirst($history->status)) }}
                    </h3>
                    <p class="text-gray-600">
                        {{ $history->location }}
                    </p>
                    <p class="text-sm text-gray-500">
                        {{ $history->remark }}
                    </p>
                    <p class="text-xs text-gray-400 mt-2">
                        {{ $history->created_at->format('d M Y h:i A') }}
                    </p>
                </div>

            @empty

                <p class="text-gray-500">
                    No tracking updates yet.
                </p>

            @endforelse

        </div>
    </div>
</div>

@endsection