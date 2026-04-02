<!DOCTYPE html>
<html lang="id" class="scroll-smooth" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $description ?? 'PT Yavasta Tiga Harmoni — Layanan transportasi premium: Sewa Mobil Mewah, Travel Keluarga, VVIP, dan Cargo Logistics terpercaya.' }}">
    <meta name="keywords" content="rental mobil mewah, travel keluarga, VVIP, cargo logistics, Yavasta, transportasi premium">
    <meta name="author" content="PT Yavasta Tiga Harmoni">
    <meta property="og:title" content="{{ $title ?? 'PT Yavasta Tiga Harmoni' }}">
    <meta property="og:description" content="{{ $description ?? 'Layanan transportasi premium terpercaya' }}">

    <title>{{ $title ?? 'PT Yavasta Tiga Harmoni' }} — Solusi Transportasi Premium</title>

    <!-- Preconnect Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Theme Init (inline, prevents FOUC) -->
    <script>
        (function() {
            var saved = localStorage.getItem('yavasta-theme') || 'dark';
            if (saved === 'system') {
                saved = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
            }
            document.documentElement.setAttribute('data-theme', saved);
        })();
    </script>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Custom Page Styles -->
    @stack('styles')
</head>
<body class="bg-charcoal text-white font-inter antialiased">

    <!-- Header -->
    @include('components.header')

    <!-- Main Content -->
    <main id="main-content">
        {{ $slot }}
    </main>

    <!-- Footer -->
    @include('components.footer')

    <!-- Global JS -->
    <script src="{{ asset('js/main.js') }}"></script>

    <!-- Page-specific Scripts -->
    @stack('scripts')
</body>
</html>
