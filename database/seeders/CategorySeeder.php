<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Drogi i chodniki',
                'slug' => 'roads-and-sidewalks',
                'description' => 'Uszkodzenia jezdni, chodników i nawierzchni.',
                'icon' => null,
                'color' => '#E74C3C',
            ],
            [
                'name' => 'Oświetlenie',
                'slug' => 'street-lighting',
                'description' => 'Problemy z oświetleniem ulicznym i uszkodzone latarnie.',
                'icon' => null,
                'color' => '#F1C40F',
            ],
            [
                'name' => 'Znaki drogowe',
                'slug' => 'traffic-signs',
                'description' => 'Uszkodzone, nieczytelne lub brakujące znaki drogowe.',
                'icon' => null,
                'color' => '#3498DB',
            ],
            [
                'name' => 'Czystość i odpady',
                'slug' => 'cleanliness-and-waste',
                'description' => 'Dzikie wysypiska, przepełnione kosze i zaśmiecone miejsca publiczne',
                'icon' => null,
                'color' => '#2ECC71',
            ],
            [
                'name' => 'Zieleń miejska',
                'slug' => 'urban-greenery',
                'description' => 'Powalone drzewa, zerwane gałęzie i problemy z terenami zielonymi.',
                'icon' => null,
                'color' => '#27AE60',
            ],
            [
                'name' => 'Mała architektura',
                'slug' => 'street-furniture',
                'description' => 'Uszkodzone ławki, kosze, wiaty i inne elementy przestrzeni publicznej.',
                'icon' => null,
                'color' => '#9B59B6',
            ],
            [
                'name' => 'Infrastruktura wodna',
                'slug' => 'water-infrastructure',
                'description' => 'Niedrożne studzienki, zalania i uszkodzenia infrastruktury wodnej.',
                'icon' => null,
                'color' => '#1ABC9C',
            ],
            [
                'name' => 'Przystanki komunikacji',
                'slug' => 'public-transport-stops',
                'description' => 'Uszkodzone wiaty, przystanki i tablice informacyjne.',
                'icon' => null,
                'color' => '#E67E22',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}