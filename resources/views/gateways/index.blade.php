@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">
        Payment Gateways
    </h1>
    <a href="{{ route('gateways.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg">
        Add Gateway
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="text-left px-6 py-4">
                    Name
                </th>
                <th class="text-left px-6 py-4">
                    Wallet Address
                </th>
            </tr>
        </thead>
        <tbody>

            @foreach($gateways as $gateway)

                <tr class="border-t">
                    <td class="px-6 py-4">
                        {{ $gateway->name }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $gateway->wallet_address }}
                    </td>
                </tr>

            @endforeach

        </tbody>
    </table>
</div>

@endsection