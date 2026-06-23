@extends('layouts.site')
@section('title', 'Upload Catalogue')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.catalogues.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Back to list</a>
    <h1 class="text-2xl font-bold text-gray-900 mt-2">Upload New Catalogue</h1>
</div>

<div class="bg-white rounded-lg shadow p-6 max-w-xl">
    <form method="POST" action="{{ route('admin.catalogues.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-400 @enderror">
            @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
            <input type="text" name="category" value="{{ old('category') }}"
                   placeholder="e.g. Trophies, Medals, Plaques"
                   class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="3"
                      class="w-full border-gray-300 rounded-md shadow-sm text-sm focus:ring-blue-500 focus:border-blue-500">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">PDF File <span class="text-red-500">*</span></label>
            <input type="file" name="pdf" accept=".pdf" required
                   class="w-full text-sm text-gray-600 @error('pdf') border-red-400 @enderror">
            <p class="text-xs text-gray-400 mt-1">Max 50 MB.</p>
            @error('pdf')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Thumbnail Image <span class="text-gray-400">(optional)</span></label>
            <input type="file" name="thumbnail" accept="image/*"
                   class="w-full text-sm text-gray-600">
            <p class="text-xs text-gray-400 mt-1">JPG or PNG, max 4 MB. Displayed in the catalogue grid.</p>
            @error('thumbnail')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="pt-2">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm px-6 py-2 rounded">
                Upload Catalogue
            </button>
        </div>
    </form>
</div>
@endsection
