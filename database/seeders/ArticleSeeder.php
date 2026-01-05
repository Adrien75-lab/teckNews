<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::factory(10)->create()->each(function ($article) {
            $tags = fake()->words(rand(2, 5));
            $article->tag($tags);
        });
    }
}
