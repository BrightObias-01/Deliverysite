@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow rounded-xl p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">
            Create Shipment
        </h1>
        <form action="{{ route('shipments.store') }}" method="POST">

            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block mb-2 text-sm font-medium">
                        Sender Name
                    </label>
                    <input type="text"
                           name="sender_name"
                           class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium">
                        Receiver Name
                    </label>
                    <input type="text"
                           name="receiver_name"
                           class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium">
                        Receiver Email
                    </label>
                    <input type="email"
                           name="receiver_email"
                           class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium">
                        Receiver Phone
                    </label>
                    <input type="text"
                           name="receiver_phone"
                           class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium">
                        Origin
                    </label>
                    <input type="text"
                           name="origin"
                           class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium">
                        Destination
                    </label>

                    <input type="text"
                           name="destination"
                           class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium">
                        Current Location
                    </label>
                    <input type="text"
                           name="current_location"
                           class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium">
                        Weight (KG)
                    </label>
                    <input type="number"
                           step="0.01"
                           name="weight"
                           class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block mb-2 text-sm font-medium">
                        Delivery Date
                    </label>
                    <input type="date"
                           name="delivery_date"
                           class="w-full border rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div class="mt-8">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">

                    Save Shipment

                </button>
            </div>
        </form>
    </div>
</div>

@endsection