<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $imageUrl = 'https://picsum.photos/800/600?random=' . rand(1, 1000);
        $imageContent = file_get_contents($imageUrl);
        $imageName = 'asset/' . Str::random(40) . '.jpg';
        Storage::disk('public')->put($imageName, $imageContent);

        $author = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['admin', 'author']);
        })->inRandomOrder()->first();

        return [
            'title' => fake()->sentence(6),
            'description' => fake()->paragraphs(5, true),
            'image' => $imageName,
            'isActive' => fake()->boolean(80),
            'isComment' => fake()->boolean(70),
            'isSharable' => fake()->boolean(90),

            'category_id' => Category::inRandomOrder()->first()->id,
            'author_id' => $author->id,
        ];
    }
}
