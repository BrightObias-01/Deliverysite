<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">
<div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-md">
    <h1 class="text-3xl font-bold mb-6 text-center">
        Admin Login
    </h1>
    <form method="POST" action="{{ route('admin.login') }}">
        @csrf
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
            class="w-full bg-blue-900 text-white py-3 rounded">
            Login
        </button>
    </form>
</div>

</body>
</html>