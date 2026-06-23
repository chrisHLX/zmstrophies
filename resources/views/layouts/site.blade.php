<!DOCTYPE html>
<html lang="en-AU">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ZMS Trophies')</title>
    <meta name="description" content="@yield('meta_description', 'ZMS Trophies — Browse our full range of trophy and award catalogues.')">

    {{-- Canonical --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:type"        content="website">
    <meta property="og:url"         content="{{ url()->current() }}">
    <meta property="og:site_name"   content="ZMS Trophies">
    <meta property="og:locale"      content="en_AU">
    <meta property="og:title"       content="@yield('title', 'ZMS Trophies')">
    <meta property="og:description" content="@yield('meta_description', 'ZMS Trophies — Browse our full range of trophy and award catalogues.')">
    <meta property="og:image"       content="{{ asset('images/06/zmsdone-300x300.png') }}">

    {{-- Twitter / X Card --}}
    <meta name="twitter:card"        content="summary">
    <meta name="twitter:title"       content="@yield('title', 'ZMS Trophies')">
    <meta name="twitter:description" content="@yield('meta_description', 'ZMS Trophies — Browse our full range of trophy and award catalogues.')">
    <meta name="twitter:image"       content="{{ asset('images/06/zmsdone-300x300.png') }}">

    {{-- LocalBusiness structured data --}}
    @verbatim
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Store",
        "name": "ZMS Trophies",
        "description": "Family owned trophy and engraving business serving the Hunter region with trophies, medals, plaques and custom engraving.",
        "url": "https://zmstrophies.com.au",
        "telephone": "+61493105783",
        "email": "sales@zmstrophies.com.au",
        "image": "https://zmstrophies.com.au/images/06/zmsdone-300x300.png",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "11 Stayard Drive",
            "addressLocality": "Largs",
            "addressRegion": "NSW",
            "postalCode": "2320",
            "addressCountry": "AU"
        },
        "sameAs": ["https://www.facebook.com/p/ZMS-Trophies-61562342937017/"]
    }
    </script>
    @endverbatim

    {{-- Favicons --}}
    <link rel="icon" type="image/png" sizes="32x32" href="/images/06/cropped-zms-logo-32x32.png">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/06/cropped-zms-logo-192x192.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/images/06/cropped-zms-logo-180x180.png">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800 font-sans antialiased min-h-screen flex flex-col">

    {{-- ===== NAV ===== --}}
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex items-center justify-between h-16">

            {{-- Logo / wordmark --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                <img src="/images/06/zmsdone.png"
                     alt="ZMS Trophies logo"
                     class="h-12 w-auto">
                <span class="font-bold text-gray-900 text-lg tracking-wide uppercase">ZMS Trophies</span>
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-700">
                <a href="{{ route('home') }}"
                   class="hover:text-brand-blue transition-colors {{ request()->routeIs('home') ? 'text-brand-blue' : '' }}">
                    Home
                </a>

                {{-- Our Catalogues dropdown --}}
                <div class="relative group">
                    <a href="{{ route('catalogues.index') }}"
                       class="flex items-center gap-1 hover:text-brand-blue transition-colors {{ request()->routeIs('catalogues.*') ? 'text-brand-blue' : '' }}">
                        Our Catalogues
                        <svg class="w-3.5 h-3.5 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                    <div class="absolute left-0 top-full pt-2 hidden group-hover:block">
                        <div class="bg-white border border-gray-100 rounded-lg shadow-lg py-2 min-w-[200px]">
                            @php
                                $navGrouped = \App\Models\Catalogue::orderBy('sort_order')->get()
                                    ->groupBy(fn($c) => preg_replace('/\s+20\d\d$/', '', $c->display_name));
                            @endphp
                            @foreach($navGrouped as $groupName => $items)
                                <p class="px-4 pt-2 pb-1 text-xs font-bold uppercase tracking-widest text-gray-400">{{ $groupName }}</p>
                                @foreach($items as $cat)
                                <a href="{{ route('catalogues.show', $cat->slug) }}"
                                   class="block px-4 py-1.5 text-sm text-gray-700 hover:bg-brand-blue hover:text-white transition-colors">
                                    {{ $cat->display_name }}
                                </a>
                                @endforeach
                            @endforeach
                        </div>
                    </div>
                </div>

                <a href="{{ route('about') }}"
                   class="hover:text-brand-blue transition-colors {{ request()->routeIs('about') ? 'text-brand-blue' : '' }}">
                    About Us
                </a>
                <a href="{{ route('contact') }}"
                   class="hover:text-brand-blue transition-colors {{ request()->routeIs('contact') ? 'text-brand-blue' : '' }}">
                    Contact Us
                </a>

                @auth
                    <a href="{{ route('admin.catalogues.index') }}" class="text-gray-400 hover:text-brand-blue transition-colors text-xs">Admin</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button class="text-gray-400 hover:text-red-500 transition-colors text-xs">Logout</button>
                    </form>
                @endauth
            </nav>

            {{-- Mobile menu button --}}
            <button id="mobile-menu-btn" class="md:hidden p-2 rounded text-gray-600 hover:text-brand-blue">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Mobile nav --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 bg-white">
            <div class="px-4 py-3 space-y-1 text-sm font-medium text-gray-700">
                <a href="{{ route('home') }}" class="block py-2 hover:text-brand-blue">Home</a>
                <div class="py-1">
                    <span class="block py-1 text-gray-500 text-xs uppercase tracking-wider">Our Catalogues</span>
                    @php
                        $mobileGrouped = \App\Models\Catalogue::orderBy('sort_order')->get()
                            ->groupBy(fn($c) => preg_replace('/\s+20\d\d$/', '', $c->display_name));
                    @endphp
                    @foreach($mobileGrouped as $groupName => $items)
                        <p class="pt-2 pb-0.5 pl-3 text-xs font-bold uppercase tracking-widest text-gray-400">{{ $groupName }}</p>
                        @foreach($items as $cat)
                        <a href="{{ route('catalogues.show', $cat->slug) }}"
                           class="block py-1.5 pl-6 hover:text-brand-blue text-sm">{{ $cat->display_name }}</a>
                        @endforeach
                    @endforeach
                </div>
                <a href="{{ route('about') }}" class="block py-2 hover:text-brand-blue">About Us</a>
                <a href="{{ route('contact') }}" class="block py-2 hover:text-brand-blue">Contact Us</a>
            </div>
        </div>
    </header>

    {{-- ===== MAIN ===== --}}
    <main class="flex-1">
        @if (session('success'))
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-4">
                <div class="bg-green-50 border border-green-200 text-green-800 rounded px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-white border-t border-gray-200 mt-auto">
        <div class="max-w-6xl mx-auto px-4 py-5 text-center text-sm text-gray-400">
            Copyright &copy; {{ date('Y') }} ZMS Trophies. All rights reserved.
        </div>
    </footer>

    <script>
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>

</body>
</html>
