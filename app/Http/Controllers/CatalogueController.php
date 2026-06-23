<?php

namespace App\Http\Controllers;

use App\Models\Catalogue;

class CatalogueController extends Controller
{
    public function index()
    {
        $catalogues = Catalogue::orderBy('sort_order')->get();
        $grouped = $this->groupCatalogues($catalogues);
        $active = $catalogues->first();
        return view('catalogues.index', compact('catalogues', 'grouped', 'active') + ['isIndexPage' => true]);
    }

    public function show(string $slug)
    {
        $catalogues = Catalogue::orderBy('sort_order')->get();
        $grouped = $this->groupCatalogues($catalogues);
        $active = $catalogues->firstWhere('slug', $slug);

        if (!$active) {
            abort(404);
        }

        return view('catalogues.index', compact('catalogues', 'grouped', 'active') + ['isIndexPage' => false]);
    }

    private function groupCatalogues($catalogues)
    {
        return $catalogues->groupBy(fn($c) => preg_replace('/\s+20\d\d$/', '', $c->display_name));
    }
}
