@extends('layouts.site')
@section('title', 'Upload — ' . $catalogue->display_name)

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 py-10">

    <div class="mb-6">
        <a href="{{ route('admin.catalogues.index') }}" class="text-sm text-brand-blue hover:underline">&larr; Back to catalogues</a>
        <h1 class="text-2xl font-bold text-brand-navy mt-2">
            {{ $catalogue->hasPdf() ? 'Replace' : 'Upload' }} — {{ $catalogue->display_name }}
        </h1>
    </div>

    @if($catalogue->hasPdf())
    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded text-sm text-blue-800">
        A PDF is already uploaded for this category. Uploading a new one will replace it.
        <a href="{{ Storage::url($catalogue->file_path) }}" target="_blank" class="underline ml-1">View current PDF</a>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('admin.catalogues.update', $catalogue) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    PDF File <span class="text-red-400">*</span>
                </label>
                <input type="file" name="pdf" accept=".pdf" required
                       class="w-full text-sm text-gray-600 @error('pdf') border border-red-400 rounded p-1 @enderror">
                <p class="text-xs text-gray-400 mt-1">Max 50 MB. PDF format only.</p>
                @error('pdf')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="bg-brand-blue hover:bg-brand-blue-dark text-white font-bold text-sm uppercase tracking-wide px-6 py-2.5 rounded transition-colors">
                    Upload Catalogue
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
