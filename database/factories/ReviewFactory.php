<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Recipe;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'recipe_id' => Recipe::factory(),
            'rating' => fake()->numberBetween(3, 5),
            'comment' => fake()->randomElement([
                'Absolutely delicious! Made this for dinner and everyone loved it.',
                'Perfect recipe, followed it exactly and it came out great!',
                'A bit tricky but totally worth the effort. Will make again!',
                'Amazing flavors! This is now a household favourite.',
                'Simple and tasty. Great for a weeknight dinner.',
                'The whole family enjoyed this. 10/10 would recommend!',
                'Incredible depth of flavor. Restaurant quality at home.',
                'Easy to follow instructions. Perfect for beginners.',
                'I added some extra spice and it was phenomenal!',
                'Best recipe I\'ve tried in a long time. Thank you!',
            ]),
        ];
    }
}
