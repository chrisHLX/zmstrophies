<?php

namespace Database\Seeders;

use App\Models\Catalogue;
use Illuminate\Database\Seeder;

class CatalogueSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['slug' => 'aussie-rules', 'display_name' => 'Aussie Rules', 'sort_order' => 1],
            ['slug' => 'corporate',    'display_name' => 'Corporate',    'sort_order' => 2],
            ['slug' => 'dance',        'display_name' => 'Dance',        'sort_order' => 3],
            ['slug' => 'football',     'display_name' => 'Football',     'sort_order' => 4],
            ['slug' => 'netball',      'display_name' => 'Netball',      'sort_order' => 5],
            ['slug' => 'rugby',        'display_name' => 'Rugby',        'sort_order' => 6],
            ['slug' => 'summer',       'display_name' => 'Summer',       'sort_order' => 7],
            ['slug' => 'w20',          'display_name' => 'W20',          'sort_order' => 8],
        ];

        foreach ($categories as $cat) {
            Catalogue::updateOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}
