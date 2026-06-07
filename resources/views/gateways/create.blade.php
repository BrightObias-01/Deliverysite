@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow rounded-xl p-6">
        <h1 class="text-2xl font-bold mb-6">
            Add Payment Gateway
        </h1>
        <form action="{{ route('gateways.store') }}" method="POST">

            @csrf

            <div class="mb-6">
                <label class="block mb-2">
                    Gateway Name
                </label>
                <input
                    type="text"
                    name="name"
                    class="w-full border rounded-lg px-4 py-3"
                    placeholder="USDT TRC20">
            </div>
            <div class="mb-6">
                <label class="block mb-2">
                    Wallet Address
                </label>
                <textarea
                    name="wallet_address"
                    rows="4"
                    class="w-full border rounded-lg px-4 py-3"></textarea>
            </div>
            <button
                class="bg-blue-600 text-white px-5 py-3 rounded-lg">
                Save Gateway
            </button>
        </form>
    </div>
</div>

@endsection