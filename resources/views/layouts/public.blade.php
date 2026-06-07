<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Express Logistics</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link
rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
</head>

<body class="bg-gray-100">
    <!-- TOP HEADER -->
    <div class="bg-white">
    <div class="max-w-7xl mx-auto px-4 py-4">
        <div class="header-top">
            <!-- Logo -->
            <div class="logo-area">
                @php
    $setting = \App\Models\Setting::first();
@endphp

@if($setting && $setting->logo)

<img
    src="{{ asset('storage/'.$setting->logo) }}"
    alt="Logo">
@endif
            </div>
            <!-- Track Button -->
            <div class="track-btn-area">
                <a href="/track"
                   class="track-btn">
                 Track Shipment
                </a>
            </div>
        </div>
    </div>
</div>

    <!-- MENU -->
    <nav class="bg-blue-900 text-white">

    <div class="max-w-7xl mx-auto">

        <div class="hidden md:flex justify-center gap-8 py-4">

            <a href="/">Home</a>
            <a href="/track">Tracking</a>
            <a href="#">Services</a>
            <a href="#">About Us</a>
            <a href="#">Contact</a>

        </div>

        <!-- Mobile Menu -->

        <div class="md:hidden p-4 flex justify-end">

            <button
                id="menuBtn"
                class="bg-white/20 p-2 rounded">

                ☰

            </button>

        </div>

        <div
            id="mobileMenu"
            class="hidden md:hidden border-t border-blue-800">
            <a href="/"
               class="block px-6 py-3 border-b border-blue-800">
                Home
            </a>
            <a href="/track"
               class="block px-6 py-3 border-b border-blue-800">
                Tracking
            </a>
            <a href="#"
               class="block px-6 py-3 border-b border-blue-800">
                Services
            </a>
            <a href="#"
               class="block px-6 py-3 border-b border-blue-800">
                About Us
            </a>
            <a href="#"
               class="block px-6 py-3">
                Contact
            </a>

        </div>

    </div>

</nav>
    <main class="py-8">

        @yield('content')

    </main>

    <!-- FOOTER -->
    <footer class="bg-blue-950 text-white mt-10">
        <div class="max-w-7xl mx-auto px-6 py-12">
            <div class="grid md:grid-cols-3 gap-10">

                <div>
                    @if($setting && $setting->logo)

<img
    src="{{ asset('storage/'.$setting->logo) }}"
    alt="Logo" class="h-16">

@endif
                    <p class="text-gray-300">
                        Reliable international logistics and cargo delivery services worldwide.
                    </p>
                </div>
                <div>
                    <h3 class="font-bold mb-4">
                        Quick Links
                    </h3>
                    <ul class="space-y-2 text-gray-300">
    <li>
        <a href="#" class="hover:text-white">
            &gt; Home
        </a>
    </li>
    <li>
        <a href="/track" class="hover:text-white">
            &gt; Tracking
        </a>
    </li>
    <li>
        <a href="#" class="hover:text-white">
            &gt; Services
        </a>
    </li>
    <li>
        <a href="#" class="hover:text-white">
            &gt; Contact
        </a>
    </li>
</ul>
                </div>
                <div>
                    <h3 class="font-bold mb-4">
                        Contact
                    </h3>
                    <div class="space-y-3">
    <div class="flex items-center gap-3">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M16 12l-4 4-4-4m8-4l-4 4-4-4" />
        </svg>

        <span>{{ $setting->contact_email ?? 'support@globalexpress.com' }}</span>
    </div>
    <div class="flex items-center gap-3">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5"
             fill="none"
             viewBox="0 0 24 24"
             stroke="currentColor">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        <span>New York, USA</span>
    </div>
</div>
                </div>
            </div>
        </div>
    </footer>

<script>

document
.getElementById('menuBtn')
.addEventListener('click', function () {

    document
    .getElementById('mobileMenu')
    .classList
    .toggle('hidden');

});

</script>

<style>

    .header-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.track-btn{
    background:#ef4444;
    color:#fff;
    text-decoration:none;
    padding:12px 24px;
    border-radius:4px;
    font-weight:600;
    display:inline-block;
    transition:.3s;
}

.track-btn:hover{
    background:#dc2626;
}

/* Mobile */

@media(max-width:768px){

    .header-top{
        justify-content:space-between;
        align-items:center;
    }

    .logo-area img{
        height:100px;
    }

    .track-btn{
        padding:10px 16px;
        font-size:13px;
    }

}

</style>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

</body>
</html>