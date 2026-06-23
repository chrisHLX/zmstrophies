@extends('layouts.site')
@section('title', 'ZMS Trophies | Trophy & Engraving Maitland NSW')
@section('meta_description', 'Browse our full range of trophies for sport, dance, corporate and school events. Family owned, Largs NSW.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="bg-brand-blue">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 py-24 text-center">
        <p class="text-blue-200 uppercase tracking-widest text-xs font-bold mb-5">Family Owned &middot; Largs NSW</p>
        <h1 class="text-white font-black text-5xl sm:text-6xl leading-tight mb-6">
            Trophies &amp; Awards<br>for Every Occasion
        </h1>
        <p class="text-blue-100 text-base leading-relaxed mb-10 max-w-md mx-auto">
            Quality trophies, medals, plaques and custom engraving for sport, schools, dance and corporate events.
        </p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('catalogues.index') }}"
               class="inline-block bg-white text-brand-blue font-bold text-sm uppercase tracking-widest px-8 py-3.5 rounded-full hover:bg-blue-50 transition-colors">
                View Catalogues
            </a>
            <a href="{{ route('contact') }}"
               class="inline-block border-2 border-white text-white font-bold text-sm uppercase tracking-widest px-8 py-3.5 rounded-full hover:bg-white/10 transition-colors">
                Contact Us
            </a>
        </div>
    </div>
</section>

{{-- ===== VALUE PROPS ===== --}}
<section class="bg-brand-navy py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 text-center sm:text-left">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-brand-blue/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-brand-blue" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15c-3.314 0-6-2.686-6-6V4h12v5c0 3.314-2.686 6-6 6z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 4H4a2 2 0 00-2 2v1a4 4 0 004 4M18 4h2a2 2 0 012 2v1a4 4 0 01-4 4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v4m-4 1h8"/>
                    </svg>
                </div>
                <div>
                    <p class="text-white font-bold text-sm mb-0.5">Wide Range</p>
                    <p class="text-blue-200 text-xs leading-relaxed">Trophies, medals, plaques and ribbons across 2 suppliers and 15 catalogues.</p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-brand-blue/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-brand-blue" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-1.414.586H8v-2.414A2 2 0 019 13z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-white font-bold text-sm mb-0.5">Custom Engraving</p>
                    <p class="text-blue-200 text-xs leading-relaxed">Names, dates, logos — personalised on any award, fast turnaround.</p>
                </div>
            </div>
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4">
                <div class="w-10 h-10 rounded-full bg-brand-blue/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-brand-blue" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-white font-bold text-sm mb-0.5">Locally Owned</p>
                    <p class="text-blue-200 text-xs leading-relaxed">Family business based in Largs NSW, proudly serving the Hunter region.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CATALOGUE GRID ===== --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-10">
            <h2 class="text-2xl sm:text-3xl font-bold text-brand-navy mb-3">Browse Our Catalogues</h2>
            <p class="text-gray-500 max-w-xl mx-auto text-sm">
                We stock awards across a wide range of sports and events — select a category to browse.
            </p>
        </div>

        {{-- Main catalogue featured banner --}}
        <a href="{{ route('catalogues.show', 'main-catalogue') }}"
           class="flex items-center justify-between gap-6 bg-brand-navy text-white rounded-2xl px-8 py-6 mb-8 hover:bg-brand-navy/90 transition-colors group">
            <div>
                <p class="text-brand-blue text-xs font-bold uppercase tracking-widest mb-1">Featured</p>
                <h3 class="text-xl font-black mb-1">Main Catalogue 2026</h3>
                <p class="text-blue-200 text-sm">Our complete range — all products in one place.</p>
            </div>
            <div class="shrink-0 flex items-center gap-3">
                <svg class="w-8 h-8 text-brand-blue" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <span class="text-sm font-bold uppercase tracking-wide group-hover:underline">View →</span>
            </div>
        </a>

        @php
            $homeGroups = \App\Models\Catalogue::orderBy('sort_order')->get()
                ->filter(fn($c) => $c->slug !== 'main-catalogue')
                ->groupBy(fn($c) => preg_replace('/\s+20\d\d$/', '', $c->display_name));
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($homeGroups as $groupName => $items)
            <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow group">
                <div class="w-10 h-10 rounded-xl bg-brand-blue/10 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5 text-brand-blue" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-brand-navy text-sm mb-3">{{ $groupName }}</h3>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($items as $cat)
                    <a href="{{ route('catalogues.show', $cat->slug) }}"
                       class="inline-block bg-brand-blue/10 hover:bg-brand-blue text-brand-blue hover:text-white text-xs font-bold px-3 py-1 rounded-full transition-colors">
                        {{ $cat->display_name }}
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CTA STRIP ===== --}}
<section class="bg-brand-blue py-14">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
        <h2 class="text-white font-bold text-2xl sm:text-3xl mb-3">Need help choosing?</h2>
        <p class="text-blue-100 text-sm mb-8 leading-relaxed">
            Not sure what you need? Give Sam a call or send a message — he'll point you in the right direction.
        </p>
        <a href="{{ route('contact') }}"
           class="inline-block bg-white text-brand-blue font-bold text-sm uppercase tracking-widest px-8 py-3 rounded-full hover:bg-blue-50 transition-colors">
            Get in Touch
        </a>
    </div>
</section>

@endsection
