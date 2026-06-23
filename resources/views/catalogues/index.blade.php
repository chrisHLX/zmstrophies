@extends('layouts.site')

@php
    $pageTitle = $isIndexPage
        ? 'Our Catalogues | ZMS Trophies'
        : ($active ? $active->display_name . ' Trophies | ZMS Trophies' : 'Our Catalogues | ZMS Trophies');

    $pageDescription = $isIndexPage
        ? 'View our trophy catalogues by category — Aussie Rules, Football, Netball, Rugby, Dance, Corporate and more.'
        : ($active ? 'View our ' . $active->display_name . ' trophy catalogue. Browse and download the latest ' . $active->display_name . ' range from ZMS Trophies, Maitland NSW.' : '');
@endphp

@section('title', $pageTitle)
@section('meta_description', $pageDescription)

@section('content')

{{-- ===== DESKTOP: sidebar + viewer ===== --}}
<div class="hidden md:flex" style="height: calc(100vh - 64px);">

    {{-- Sidebar --}}
    <aside class="w-56 shrink-0 border-r border-gray-200 bg-gray-50 overflow-y-auto flex flex-col">

        {{-- Main catalogue pinned at top --}}
        @php $main = $catalogues->firstWhere('slug', 'main-catalogue'); @endphp
        @if($main)
        <div class="px-3 pt-4 pb-3 border-b border-gray-200">
            <a href="{{ route('catalogues.show', 'main-catalogue') }}"
               class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-bold transition-colors
                      {{ $active && $active->slug === 'main-catalogue'
                         ? 'bg-brand-blue text-white'
                         : 'bg-brand-blue/10 text-brand-blue hover:bg-brand-blue hover:text-white' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                Main Catalogue 2026
            </a>
        </div>
        @endif

        <div class="px-4 pt-4 pb-2">
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">By Sport</p>
        </div>
        @foreach($grouped->filter(fn($items, $key) => $key !== 'Main Catalogue') as $groupName => $items)
        <div class="px-4 pt-2 pb-1">
            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">{{ $groupName }}</p>
            @foreach($items as $cat)
            <a href="{{ route('catalogues.show', $cat->slug) }}"
               class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium transition-colors mb-0.5
                      {{ $active && $active->slug === $cat->slug
                         ? 'bg-brand-blue text-white'
                         : 'text-gray-600 hover:bg-brand-blue/10 hover:text-brand-blue' }}">
                <svg class="w-3.5 h-3.5 shrink-0 opacity-60" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                {{ $cat->display_name }}
            </a>
            @endforeach
        </div>
        @endforeach
    </aside>

    {{-- Viewer --}}
    <div class="flex-1 flex flex-col overflow-hidden">
        @if($active && $active->hasPdf())
            <div class="flex items-center justify-between px-5 py-2.5 border-b border-gray-200 bg-white shrink-0">
                <h1 class="text-sm font-bold text-brand-navy">{{ $active->display_name }}</h1>
                <a href="{{ Storage::url($active->file_path) }}"
                   download
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-blue hover:underline uppercase tracking-wide">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Download
                </a>
            </div>
            <iframe
                src="{{ Storage::url($active->file_path) }}"
                class="flex-1 w-full border-0"
                title="{{ $active->display_name }} Catalogue">
            </iframe>
        @else
            <div class="flex-1 flex flex-col items-center justify-center text-gray-400">
                <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                <p class="text-base font-medium">Select a catalogue from the sidebar.</p>
            </div>
        @endif
    </div>
</div>

{{-- ===== MOBILE: pill strip + download ===== --}}
<div class="md:hidden">

    {{-- Horizontal scrollable group strip --}}
    <div class="border-b border-gray-200 bg-gray-50 px-4 pt-4 pb-3 overflow-x-auto">
        <div class="flex gap-4 min-w-max">
            {{-- Main catalogue first --}}
            @if($catalogues->firstWhere('slug', 'main-catalogue'))
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1.5">Featured</p>
                <a href="{{ route('catalogues.show', 'main-catalogue') }}"
                   class="px-3 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide whitespace-nowrap transition-colors
                          {{ $active && $active->slug === 'main-catalogue'
                             ? 'bg-brand-navy text-white'
                             : 'bg-brand-navy/10 border border-brand-navy text-brand-navy' }}">
                    Main Catalogue 2026
                </a>
            </div>
            @endif
            @foreach($grouped->filter(fn($items, $key) => $key !== 'Main Catalogue') as $groupName => $items)
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1.5">{{ $groupName }}</p>
                <div class="flex gap-1.5">
                    @foreach($items as $cat)
                    <a href="{{ route('catalogues.show', $cat->slug) }}"
                       class="px-3 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide whitespace-nowrap transition-colors
                              {{ $active && $active->slug === $cat->slug
                                 ? 'bg-brand-blue text-white'
                                 : 'bg-white border border-brand-blue text-brand-blue' }}">
                        {{ $cat->display_name }}
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Mobile PDF actions --}}
    @if($active && $active->hasPdf())
    <div class="px-4 py-8 text-center">
        <div class="mx-auto mb-4 w-16 h-16 rounded-full bg-brand-blue/10 flex items-center justify-center">
            <svg class="w-8 h-8 text-brand-blue" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6M9 17h4"/>
            </svg>
        </div>
        <h2 class="text-lg font-bold text-brand-navy mb-2">{{ $active->display_name }}</h2>
        <p class="text-gray-500 text-sm mb-6 leading-relaxed">
            Tap below to open the catalogue in your PDF viewer, or download it to browse offline.
        </p>
        <div class="flex flex-col gap-3">
            <a href="{{ Storage::url($active->file_path) }}"
               target="_blank" rel="noopener"
               class="inline-block bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-sm uppercase tracking-widest px-8 py-3 rounded-full transition-colors">
                Open PDF
            </a>
            <a href="{{ Storage::url($active->file_path) }}"
               download
               class="inline-block border-2 border-brand-navy text-brand-navy hover:bg-brand-navy hover:text-white font-bold text-sm uppercase tracking-widest px-8 py-3 rounded-full transition-colors">
                Download PDF
            </a>
        </div>
    </div>
    @endif

</div>

@endsection
