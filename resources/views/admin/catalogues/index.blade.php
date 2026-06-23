@extends('layouts.site')
@section('title', 'Admin — Manage Catalogues')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10">

    <h1 class="text-2xl font-bold text-brand-navy mb-8">Manage Catalogues</h1>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                <tr>
                    <th class="px-5 py-3 text-left">Category</th>
                    <th class="px-5 py-3 text-left">PDF Status</th>
                    <th class="px-5 py-3 text-left">Last Updated</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($catalogues as $catalogue)
                <tr>
                    <td class="px-5 py-4 font-semibold text-gray-900">{{ $catalogue->display_name }}</td>
                    <td class="px-5 py-4">
                        @if($catalogue->hasPdf())
                            <span class="inline-flex items-center gap-1.5 text-green-700 font-medium">
                                <span class="w-2 h-2 rounded-full bg-green-500 inline-block"></span>
                                PDF uploaded
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 text-gray-400">
                                <span class="w-2 h-2 rounded-full bg-gray-300 inline-block"></span>
                                No PDF yet
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-gray-500">
                        {{ $catalogue->updated_at->format('d M Y') }}
                    </td>
                    <td class="px-5 py-4 text-right flex items-center justify-end gap-4">
                        @if($catalogue->hasPdf())
                            <a href="{{ Storage::url($catalogue->file_path) }}"
                               target="_blank"
                               class="text-brand-blue hover:underline text-xs">View</a>
                            <form method="POST" action="{{ route('admin.catalogues.destroy', $catalogue) }}"
                                  onsubmit="return confirm('Remove the {{ $catalogue->display_name }} PDF?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 text-xs">Remove PDF</button>
                            </form>
                        @endif
                        <a href="{{ route('admin.catalogues.edit', $catalogue) }}"
                           class="bg-brand-blue hover:bg-brand-blue-dark text-white text-xs font-medium px-3 py-1.5 rounded transition-colors">
                            {{ $catalogue->hasPdf() ? 'Replace PDF' : 'Upload PDF' }}
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
