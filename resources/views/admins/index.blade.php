@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">
        Admin Management
    </h1>
    <a
        href="{{ route('admins.create') }}"
        class="bg-blue-900 text-white px-4 py-2 rounded">
        Add Admin
    </a>
</div>
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full">
        <thead>
            <tr>
                <th class="p-4 text-left">Name</th>
                <th class="p-4 text-left">Email</th>
                <th class="p-4 text-left">Action</th>
            </tr>
        </thead>
        <tbody>

        @foreach($admins as $admin)
            <tr class="border-t">
                <td class="p-4">
                    {{ $admin->name }}
                </td>
                <td class="p-4">
                    {{ $admin->email }}
                </td>
                <td class="p-4">
                    @if(auth()->id() != $admin->id)
                    <form
                        action="{{ route('admins.destroy', $admin->id) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            class="bg-red-600 text-white px-3 py-2 rounded">
                            Delete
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