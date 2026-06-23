@extends('layouts.site')
@section('title', 'Contact Us | ZMS Trophies')
@section('meta_description', 'Get in touch with ZMS Trophies. Call, email, or send us a message — we\'re based in Largs NSW and ready to help with your trophy and award needs.')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-16">

    <h1 class="text-3xl font-bold text-brand-navy mb-10">Contact Us</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

        {{-- ===== LEFT: Contact details ===== --}}
        <div>
            <div class="flex items-center gap-2 mb-2 text-brand-blue">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <h2 class="text-xl font-bold text-brand-navy mb-1">Send us a message!</h2>
            <p class="text-gray-500 text-sm mb-8">We'd love to hear from you. Fill in the form and we'll be in touch.</p>

            <ul class="space-y-4 text-sm text-gray-700">
                <li class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-brand-blue shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>0493 105 783</span>
                </li>
                <li class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-brand-blue shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>sales@zmstrophies.com.au</span>
                </li>
                <li class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-brand-blue shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>11 Stayard Drive, Largs NSW 2320</span>
                </li>
            </ul>

            <div class="mt-8">
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-3">Follow on Social</p>
                <a href="https://www.facebook.com/p/ZMS-Trophies-61562342937017/"
                   target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 text-brand-blue hover:text-brand-blue-dark transition-colors font-medium text-sm">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    ZMS Trophies on Facebook
                </a>
            </div>
        </div>

        {{-- ===== RIGHT: Contact form ===== --}}
        <div>
            <form method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full rounded-md border-gray-300 shadow-sm text-sm focus:ring-brand-blue focus:border-brand-blue
                                  @error('name') border-red-400 @enderror">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Email <span class="text-red-400">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-md border-gray-300 shadow-sm text-sm focus:ring-brand-blue focus:border-brand-blue
                                  @error('email') border-red-400 @enderror">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Message</label>
                    <textarea name="message" rows="5"
                              class="w-full rounded-md border-gray-300 shadow-sm text-sm focus:ring-brand-blue focus:border-brand-blue">{{ old('message') }}</textarea>
                </div>

                <p class="text-xs text-gray-400">
                    By submitting this form you consent to ZMS Trophies using your details to respond to your enquiry.
                </p>

                <button type="submit"
                        class="w-full bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-sm uppercase tracking-wider py-3 rounded transition-colors">
                    Submit
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
