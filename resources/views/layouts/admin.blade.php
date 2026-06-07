<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    
<div class="min-h-screen flex">
    <!-- Desktop Sidebar -->
    <aside class="hidden md:block w-64 bg-slate-900 text-white">
        <div class="p-6 border-b border-slate-700">
            <h2 class="text-xl font-bold">
                Logistics Admin
            </h2>
        </div>
        <nav class="p-4 space-y-2">
            <a href="#"
               class="block px-4 py-2 rounded hover:bg-slate-800">
                Dashboard
            </a>
            <a href="{{ route('shipments.index') }}"
               class="block px-4 py-2 rounded hover:bg-slate-800">
                Shipments
            </a>
            <a href="{{ route('shipments.create') }}"
               class="block px-4 py-2 rounded hover:bg-slate-800">
                Create Shipment
            </a>
            <a href="{{ route('admins.index') }}"
               class="block px-4 py-2 rounded hover:bg-slate-800">
                Admin Management
            </a>
            <a href="{{ route('gateways.index') }}"
               class="block px-4 py-2 rounded hover:bg-slate-800">
                Payment Gateways
            </a>
            <a href="{{ route('submissions.index') }}"
               class="block px-4 py-2 rounded hover:bg-slate-800">
                Payment Submissions
            </a>
            <a href="{{ route('settings.edit') }}"
               class="block px-4 py-2 rounded hover:bg-slate-800">
                Settings
            </a>
        </nav>
    </aside>
    <div class="flex-1">
        <!-- Mobile Header -->
        <div class="md:hidden bg-slate-900 text-white p-4">
            <h2 class="font-bold">
                Logistics Admin
            </h2>
        </div>
        <main class="p-4 md:p-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 border border-green-300 p-4 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')

        </main>
    </div>
</div>

</body>
</html>