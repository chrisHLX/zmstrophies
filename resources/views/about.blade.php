@extends('layouts.site')
@section('title', 'About Us | ZMS Trophies')
@section('meta_description', 'Learn about ZMS Trophies — a local family owned trophy and engraving business based in Largs NSW, owned and operated by Sam Cork.')

@section('content')

{{-- ===== HERO ===== --}}
<section class="bg-brand-navy overflow-hidden">
    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 flex items-center" style="min-height: 320px;">
        <div class="relative z-10 py-14 w-72 sm:w-96 shrink-0">
            <p class="text-brand-blue uppercase tracking-widest text-xs font-bold mb-2">Our Story</p>
            <h1 class="text-white font-black text-4xl sm:text-5xl leading-tight mb-4">About Us</h1>
            <p class="text-blue-100 text-sm leading-relaxed max-w-xs">
                Family owned &amp; operated out of Largs, NSW — crafting quality awards for the moments that matter.
            </p>
        </div>
        <div class="absolute top-0 bottom-0 right-0 flex items-center pointer-events-none select-none"
             style="left: 280px;">
            <span class="font-black leading-none whitespace-nowrap"
                  style="font-size: clamp(70px, 14vw, 190px); letter-spacing: -0.02em; transform: translateX(20%); opacity: 0.07; color: #fff;">
                ZMS
            </span>
        </div>
    </div>
</section>

{{-- ===== MEET SAM ===== --}}
<section class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row items-center gap-12">

            {{-- Photo --}}
            <div class="shrink-0 flex flex-col items-center">
                <div class="relative">
                    <div class="absolute -inset-3 rounded-full bg-brand-blue opacity-10"></div>
                    <img src="/images/06/zmscork-300x262.png"
                         alt="Sam Cork — owner of ZMS Trophies"
                         class="relative w-56 h-56 object-cover object-top rounded-full border-4 border-brand-blue shadow-xl">
                </div>
                <p class="mt-4 font-bold text-brand-navy text-lg">Sam Cork</p>
                <p class="text-sm text-gray-400 uppercase tracking-wider">Owner &amp; Operator</p>
            </div>

            {{-- Text --}}
            <div>
                <h2 class="text-3xl font-bold text-brand-navy mb-4">Meet the person behind the trophies</h2>
                <p class="text-gray-600 leading-relaxed mb-4">
                    ZMS Trophies is owned and operated by Sam Cork — a proud local identity based in Largs, NSW.
                    What started as a passion for recognising achievement has grown into a trusted,
                    family-run business serving clubs, schools, and organisations right across the Hunter region.
                </p>
                <p class="text-gray-600 leading-relaxed">
                    Sam takes pride in the personal touch that only a small, independent business can offer.
                    Whether you need a single engraved plaque or hundreds of medals for a sporting carnival,
                    you can count on fast turnarounds, honest advice, and quality results every time.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- ===== STATS ===== --}}
<section class="bg-brand-blue py-14">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="grid grid-cols-3 gap-8 text-center text-white">
            <div>
                <p class="text-4xl font-black mb-1">1000s</p>
                <p class="text-blue-100 text-sm uppercase tracking-wide">Awards Delivered</p>
            </div>
            <div>
                <p class="text-4xl font-black mb-1">100%</p>
                <p class="text-blue-100 text-sm uppercase tracking-wide">Family Owned</p>
            </div>
            <div>
                <p class="text-4xl font-black mb-1">Local</p>
                <p class="text-blue-100 text-sm uppercase tracking-wide">Largs, NSW</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== WHY CHOOSE US ===== --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-brand-navy mb-3">Why choose ZMS Trophies?</h2>
            <p class="text-gray-500 max-w-xl mx-auto">We're not a faceless online store — we're your neighbours, and we treat every order that way.</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">

            <div class="bg-white rounded-2xl p-8 shadow-sm text-center">
                <div class="mx-auto mb-5 w-14 h-14 rounded-full bg-brand-blue/10 flex items-center justify-center">
                    {{-- Trophy icon --}}
                    <svg class="w-7 h-7 text-brand-blue" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 15c-3.314 0-6-2.686-6-6V4h12v5c0 3.314-2.686 6-6 6z"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M6 4H4a2 2 0 00-2 2v1a4 4 0 004 4M18 4h2a2 2 0 012 2v1a4 4 0 01-4 4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v4m-4 1h8"/>
                    </svg>
                </div>
                <h3 class="font-bold text-brand-navy text-lg mb-2">Quality Products</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    We source from trusted suppliers and stock a wide range of trophies, medals, and plaques to suit any occasion and budget.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-sm text-center">
                <div class="mx-auto mb-5 w-14 h-14 rounded-full bg-brand-blue/10 flex items-center justify-center">
                    {{-- Engraving / pen icon --}}
                    <svg class="w-7 h-7 text-brand-blue" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a2 2 0 01-1.414.586H8v-2.414A2 2 0 019 13z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-brand-navy text-lg mb-2">Custom Engraving</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Personalised engraving is our speciality. Names, dates, logos — we'll make sure every award tells the right story.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-8 shadow-sm text-center">
                <div class="mx-auto mb-5 w-14 h-14 rounded-full bg-brand-blue/10 flex items-center justify-center">
                    {{-- Heart / local icon --}}
                    <svg class="w-7 h-7 text-brand-blue" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-brand-navy text-lg mb-2">Truly Local</h3>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Based in Largs, NSW — we know our community and love supporting local sport, schools, and events in the Hunter Valley.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="py-16 bg-white border-t border-gray-100">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
        <h2 class="text-2xl font-bold text-brand-navy mb-3">Ready to get started?</h2>
        <p class="text-gray-500 mb-8">Browse our catalogue range or get in touch — Sam will get back to you quickly.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('catalogues.index') }}"
               class="inline-block bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-sm uppercase tracking-widest px-8 py-3 rounded-full transition-colors">
                View Catalogues
            </a>
            <a href="{{ route('contact') }}"
               class="inline-block border-2 border-brand-navy text-brand-navy hover:bg-brand-navy hover:text-white font-bold text-sm uppercase tracking-widest px-8 py-3 rounded-full transition-colors">
                Contact Us
            </a>
        </div>
    </div>
</section>

@endsection
