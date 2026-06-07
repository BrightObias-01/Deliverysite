@extends('layouts.admin')

@section('content')

<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        All Shipments
    </h1>
    <a href="{{ route('shipments.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
        Create Shipment
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="text-left px-6 py-4">Tracking No</th>
                <th class="text-left px-6 py-4">Sender</th>
                <th class="text-left px-6 py-4">Receiver</th>
                <th class="text-left px-6 py-4">Status</th>
                <th class="text-left px-6 py-4">Actions</th>
            </tr>
        </thead>
        <tbody>

            @forelse($shipments as $shipment)

                <tr class="border-t">
                    <td class="px-6 py-4 font-medium">
                        {{ $shipment->tracking_no }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $shipment->sender_name }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $shipment->receiver_name }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">
                            {{ str_replace('_', ' ', ucfirst($shipment->status)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('histories.index', $shipment->id) }}"
                         class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm">
                        Updates
                        </a>
                        <br><br>
                        <a href="{{ route('holds.create', $shipment->id) }}"
                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm">
                        Hold
                       </a>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="4" class="text-center py-8 text-gray-500">
                        No shipments found
                    </td>
                </tr>

            @endforelse

        </tbody>
    </table>
</div>

@endsection