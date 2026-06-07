@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">
    Add Admin
</h1>
<form
    action="{{ route('admins.store') }}"
    method="POST"
    class="bg-white p-6 rounded-xl shadow">

    @csrf

    <div class="mb-4">
        <label>Name</label>
        <input
            type="text"
            name="name"
            class="w-full border rounded px-4 py-3">

    </div>
    <div class="mb-4">
        <label>Email</label>
        <input
            type="email"
            name="email"
            class="w-full border rounded px-4 py-3">
    </div>
    <div class="mb-6">
        <label>Password</label>
        <input
            type="password"
            name="password"
            class="w-full border rounded px-4 py-3">
    </div>
    <button
        class="bg-blue-900 text-white px-6 py-3 rounded">
        Create Admin
    </button>
</form>

@endsection