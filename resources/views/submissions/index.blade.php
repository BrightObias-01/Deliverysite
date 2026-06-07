@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-6">

    <h1 class="text-2xl font-bold">
        Payment Submissions
    </h1>

</div>

<div class="bg-white rounded-xl shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-gray-100">

            <tr>
                <th class="px-6 py-4 text-left">
                    Tracking No
                </th>

                <th class="px-6 py-4 text-left">
                    Gateway
                </th>

                <th class="px-6 py-4 text-left">
                    Amount
                </th>

                <th class="px-6 py-4 text-left">
                    Status
                </th>

                <th class="px-6 py-4 text-left">
                    Proof
                </th>

                <th class="px-6 py-4 text-left">
                    Action
                </th>
            </tr>

        </thead>

        <tbody>

        @foreach($submissions as $submission)

        <tr class="border-t">

            <td class="px-6 py-4">
                {{ $submission->shipment->tracking_no }}
            </td>

            <td class="px-6 py-4">
                {{ $submission->gateway->name }}
            </td>

            <td class="px-6 py-4">
                ${{ number_format($submission->amount,2) }}
            </td>

            <td class="px-6 py-4">
                {{ ucfirst($submission->status) }}
            </td>

            <td class="px-6 py-4">

                <a
                    href="{{ asset('storage/'.$submission->proof_image) }}"
                    target="_blank"
                    class="text-blue-600">

                    View Proof

                </a>

            </td>

            <td class="px-6 py-4 space-x-2">

                @if($submission->status == 'pending')

                <form
                    action="{{ route('submissions.approve',$submission->id) }}"
                    method="POST"
                    class="inline">

                    @csrf

                    <button
                        class="bg-green-600 text-white px-3 py-2 rounded">

                        Approve

                    </button>

                </form>

                <form
                    action="{{ route('submissions.reject',$submission->id) }}"
                    method="POST"
                    class="inline">

                    @csrf

                    <button
                        class="bg-red-600 text-white px-3 py-2 rounded">

                        Reject

                    </button>

                </form>

                @endif

            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>

@endsection