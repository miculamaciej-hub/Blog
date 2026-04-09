<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'title' => 'Witaj w świecie Laravel!',
                'slug' => 'witaj-w-swiecie-laravel',
                'content' => 'Laravel to jeden z najpopularniejszych frameworków PHP. Pozwala budować nowoczesne aplikacje webowe szybko i przyjemnie.',
                'author' => 'Admin',
                'is_published' => 1,
                'likes' => rand(0, 42),
            ],
            [
                'title' => 'Jak działa Eloquent ORM?',
                'slug' => 'jak-dziala-eloquent-orm',
                'content' => 'Eloquent to potężny ORM wbudowany w Laravel. Dzięki niemu możesz komunikować się z bazą danych używając czystego PHP.',
                'author' => 'Admin',
                'is_published' => 1,
                'likes' => rand(0, 42),
            ],
            [
                'title' => 'Blade — silnik szablonów Laravel',
                'slug' => 'blade-silnik-szablonow',
                'content' => 'Blade to lekki ale bardzo potężny silnik szablonów. Ten blog właśnie używa Blade do renderowania stron!',
                'author' => 'Admin',
                'is_published' => 1,
                'likes' => rand(0, 42),
            ],
            [
                'title' => 'Filament — panel admina w 5 minut',
                'slug' => 'filament-panel-admina',
                'content' => 'Filament to niesamowite narzędzie które pozwala zbudować pełny panel administracyjny niemal bez pisania kodu.',
                'author' => 'Admin',
                'is_published' => 1,
                'likes' => rand(0, 42),
            ],
        ];

        foreach ($posts as $data) {
            Post::create($data);
        }
    }
}