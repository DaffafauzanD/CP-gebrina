<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    @include('components.google-tag')
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    @include('components.seo')

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" sizes="48x48" href="{{ \App\Support\VersionedAsset::url('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ \App\Support\VersionedAsset::url('favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ \App\Support\VersionedAsset::url('favicon-192x192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ \App\Support\VersionedAsset::url('apple-touch-icon.png') }}">

    {{-- Google Fonts dimuat tanpa memblokir render: halaman langsung tampil dengan
         font sistem, lalu berganti ke Plus Jakarta Sans begitu CSS-nya tiba. --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"></noscript>

    <!-- Structured Data -->
    @include('components.schema.local-business')
    @yield('schema_json')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-800 bg-slate-50 flex flex-col min-h-screen">
    @if($googleTagManagerId = config('services.google_tag_manager.id'))
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $googleTagManagerId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    <!-- Top Announcement Bar -->
    <div class="bg-amber-500 text-slate-950 py-2 px-4 text-xs sm:text-sm font-semibold text-center flex items-center justify-center space-x-2">
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-extrabold bg-slate-900 text-amber-400 uppercase tracking-wider animate-pulse">
            24/7 Standby
        </span>
        <span>Layanan Sedot WC & Septic Tank Jabodetabek — Tanggap Cepat, Langsung Meluncur!</span>
        <a href="https://wa.me/{{ config('company.contact.whatsapp_number') }}?text={{ urlencode(config('company.contact.whatsapp_message_default')) }}" target="_blank" class="underline hover:text-white font-bold hidden md:inline-block">
            Hubungi Sekarang &rarr;
        </a>
    </div>

    <!-- Header Navigation Component -->
    @include('components.navbar')

    <!-- Flash Messages -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition class="bg-emerald-700 text-white px-4 py-3 shadow-lg fixed top-20 right-4 z-50 rounded-xl flex items-center space-x-3 border border-emerald-400">
            <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div class="text-sm font-medium">{{ session('success') }}</div>
            <button @click="show = false" class="text-emerald-200 hover:text-white font-bold">&times;</button>
        </div>
    @endif

    <!-- Main Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Floating WhatsApp Button -->
    @include('components.floating-wa')

    <!-- Footer Component -->
    @include('components.footer')

</body>
</html>
