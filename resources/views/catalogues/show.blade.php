@extends('layouts.site')
@section('title', $catalogue->title)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-6">

    <div class="mb-4">
        <a href="{{ route('catalogues.index') }}" class="text-sm text-brand-blue hover:underline">&larr; Back to catalogues</a>
    </div>

    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-brand-navy">{{ $catalogue->title }}</h1>
        @if ($catalogue->category)
            <span class="inline-block mt-1 text-xs text-brand-blue font-medium uppercase tracking-wide">{{ $catalogue->category }}</span>
        @endif
        @if ($catalogue->description)
            <p class="mt-2 text-gray-600">{{ $catalogue->description }}</p>
        @endif
    </div>

    {{-- Desktop: inline iframe PDF viewer --}}
    <div class="hidden md:block bg-white rounded-lg shadow overflow-hidden" style="height: 85vh;">
        <iframe
            src="{{ Storage::url($catalogue->file_path) }}"
            class="w-full h-full border-0"
            title="{{ $catalogue->title }}">
        </iframe>
    </div>

    {{-- Mobile: PDF viewer not supported — show open/download options --}}
    <div class="md:hidden bg-gray-50 border border-gray-200 rounded-2xl p-8 text-center">
        <div class="mx-auto mb-5 w-16 h-16 rounded-full bg-brand-blue/10 flex items-center justify-center">
            <svg class="w-8 h-8 text-brand-blue" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 13h6M9 17h4"/>
            </svg>
        </div>
        <h2 class="text-lg font-bold text-brand-navy mb-2">{{ $catalogue->title }}</h2>
        <p class="text-gray-500 text-sm mb-6 leading-relaxed">
            Tap below to open the catalogue in your PDF viewer, or download it to browse at your own pace.
        </p>
        <div class="flex flex-col gap-3">
            <a href="{{ Storage::url($catalogue->file_path) }}"
               target="_blank"
               rel="noopener"
               class="inline-block bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-sm uppercase tracking-widest px-8 py-3 rounded-full transition-colors">
                Open PDF
            </a>
            <a href="{{ Storage::url($catalogue->file_path) }}"
               download
               class="inline-block border-2 border-brand-navy text-brand-navy hover:bg-brand-navy hover:text-white font-bold text-sm uppercase tracking-widest px-8 py-3 rounded-full transition-colors">
                Download PDF
            </a>
        </div>
    </div>

    <div class="mt-4 hidden md:flex justify-end">
        <a href="{{ Storage::url($catalogue->file_path) }}"
           download
           class="inline-block bg-brand-blue hover:bg-brand-blue-dark text-white text-sm font-medium px-5 py-2 rounded-full transition-colors">
            Download PDF
        </a>
    </div>

</div>
@endsection
