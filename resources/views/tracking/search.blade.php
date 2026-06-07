@extends('layouts.public')

@section('content')

<div class="max-w-7xl mx-auto px-4 py-6 md:py-10">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-12">

        <!-- Head Office -->
        <div>

            <div class="bg-white shadow rounded-lg p-5 md:p-8">

                <h2 class="text-3xl md:text-4xl font-bold text-blue-900 mb-4">
                    HEAD OFFICE
                </h2>

                <p class="text-gray-600 mb-6">
                    Get in touch with us through these ways
                </p>

                <div class="space-y-5">

                    <div class="flex items-start gap-3">

                        <div class="text-gray-700 mt-1">
                            📍
                        </div>

                        <div>
                            <h4 class="font-bold uppercase">
                                Address
                            </h4>

                            <p class="text-gray-600">
                                458 Street, New York, USA
                            </p>
                        </div>

                    </div>

                    <div class="flex items-start gap-3">

                        <div class="text-gray-700 mt-1">
                            ✉️
                        </div>

                        <div>
                            <h4 class="font-bold uppercase">
                                Email Address
                            </h4>

                            <p class="text-gray-600 break-all">
                                support@globalexpress.com
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <!-- Tracking Form -->
        <div>

            <h1 class="text-3xl md:text-5xl font-bold text-blue-900 mb-3">
                TRACK SHIPMENTS
            </h1>

            <p class="text-gray-600 mb-6">
                Find out exactly where your shipment is right now and when it will arrive.
            </p>

            <form action="{{ route('tracking.result') }}" method="POST">

                @csrf

                <input
                    type="text"
                    name="tracking_no"
                    placeholder="Enter Tracking Code"
                    class="w-full border rounded px-4 py-3 mb-5 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>

                <div class="text-center lg:text-left">

                    <button
                        type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded font-semibold transition">

                        START TRACKING

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection