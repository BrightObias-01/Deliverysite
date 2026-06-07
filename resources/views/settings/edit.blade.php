@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">
    Settings
</h1>
<form
    action="{{ route('settings.update') }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white p-6 rounded-xl shadow">

    @csrf

    <div class="mb-4">
        <label>Site Name</label>
        <input
            type="text"
            name="site_name"
            value="{{ $setting->site_name ?? '' }}"
            class="w-full border rounded px-4 py-3">

    </div>
    <div class="mb-4">
        <label>Contact Email</label>
        <input
            type="email"
            name="contact_email"
            value="{{ $setting->contact_email ?? '' }}"
            class="w-full border rounded px-4 py-3">

    </div>
    <div class="mb-4">
        <label>Logo</label>
        <input
            type="file"
            name="logo"
            class="w-full border rounded px-4 py-3">
    </div>
    <hr class="my-6">
    <h3 class="font-bold mb-4">
        Admin Account
    </h3>
    <div class="mb-4">
        <label>Admin Email</label>
        <input
            type="email"
            name="admin_email"
            value="{{ auth()->user()->email }}"
            class="w-full border rounded px-4 py-3">

    </div>
    <div class="mb-4">
        <label>New Password</label>
        <input
            type="password"
            name="password"
            class="w-full border rounded px-4 py-3">

    </div>
    <button
        class="bg-blue-900 text-white px-6 py-3 rounded">
        Save Settings
    </button>
</form>

@endsection