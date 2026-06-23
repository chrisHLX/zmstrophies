<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Catalogue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CatalogueController extends Controller
{
    public function index()
    {
        $catalogues = Catalogue::orderBy('sort_order')->get();
        return view('admin.catalogues.index', compact('catalogues'));
    }

    public function edit(Catalogue $catalogue)
    {
        return view('admin.catalogues.edit', compact('catalogue'));
    }

    public function update(Request $request, Catalogue $catalogue)
    {
        $request->validate([
            'pdf' => 'required|file|mimes:pdf|max:51200',
        ]);

        if ($catalogue->file_path) {
            Storage::disk('public')->delete($catalogue->file_path);
        }

        $path = $request->file('pdf')->store('catalogues', 'public');
        $catalogue->update(['file_path' => $path]);

        return redirect()->route('admin.catalogues.index')
            ->with('success', "'{$catalogue->display_name}' catalogue updated.");
    }

    public function destroy(Catalogue $catalogue)
    {
        if ($catalogue->file_path) {
            Storage::disk('public')->delete($catalogue->file_path);
            $catalogue->update(['file_path' => null]);
        }

        return redirect()->route('admin.catalogues.index')
            ->with('success', "'{$catalogue->display_name}' PDF removed.");
    }
}
