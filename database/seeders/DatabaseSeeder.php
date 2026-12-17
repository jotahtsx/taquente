<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Últimas', 'slug' => 'ultimas', 'color' => '#1d4ed8', 'show_on_home' => true],
            ['name' => 'Política', 'slug' => 'politica', 'color' => '#1e40af', 'show_on_home' => true],
            ['name' => 'Polícia', 'slug' => 'policia', 'color' => '#dc2626', 'show_on_home' => true],
            ['name' => 'Piauí', 'slug' => 'piaui', 'color' => '#047857', 'show_on_home' => true],
            ['name' => 'Municípios', 'slug' => 'municipios', 'color' => '#b45309', 'show_on_home' => true],
            ['name' => 'Ceará', 'slug' => 'ceara', 'color' => '#0f766e', 'show_on_home' => true],
            ['name' => 'Maranhão', 'slug' => 'maranhao', 'color' => '#9333ea', 'show_on_home' => true],
            ['name' => 'Blogs e Colunas', 'slug' => 'blogs-e-colunas', 'color' => '#4338ca', 'show_on_home' => true],
            ['name' => 'Podcast', 'slug' => 'podcast', 'color' => '#ea580c', 'show_on_home' => true],
            ['name' => 'Esportes', 'slug' => 'esportes', 'color' => '#15803d', 'show_on_home' => true],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
