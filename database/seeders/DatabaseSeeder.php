<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Recipe;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── 1. Admin Account ───────────────────────────────────────
        // Login: admin@flavorhub.com / password
        $admin = User::create([
            'name'              => 'FlavorHub Admin',
            'email'             => 'admin@flavorhub.com',
            'password'          => Hash::make('password'),
            'role'              => 'admin',
            'email_verified_at' => now(),   // Admins are pre-verified
            'bio'               => 'Platform administrator for FlavorHub.',
            'is_banned'         => false,
        ]);

        // ─── 2. Demo Users (known credentials, verified) ─────────────
        // Useful for testing/demo — easy to log in as a regular user
        $demoUsers = collect([
            ['name' => 'Alice Foodie',   'email' => 'alice@flavorhub.com'],
            ['name' => 'Bob Chef',       'email' => 'bob@flavorhub.com'],
            ['name' => 'Clara Gourmet',  'email' => 'clara@flavorhub.com'],
        ])->map(fn($data) => User::create([
            'name'              => $data['name'],
            'email'             => $data['email'],
            'password'          => Hash::make('password'),
            'role'              => 'user',
            'email_verified_at' => now(),   // Verified — can create recipes & reviews
            'bio'               => fake()->sentence(10),
            'is_banned'         => false,
        ]));

        // ─── 3. Random Verified Users (factory) ──────────────────────
        $verifiedUsers = User::factory(10)->create([
            'email_verified_at' => now(),
            'role'              => 'user',
        ]);

        // ─── 4. Unverified Users (to demo the verification banner) ───
        $unverifiedUsers = User::factory(3)->unverified()->create([
            'role' => 'user',
        ]);

        // All regular users combined (excluding admin)
        $allUsers = $demoUsers
            ->concat($verifiedUsers)
            ->concat($unverifiedUsers);

        // ─── 5. Recipes (spread across all users except admin) ────────
        $recipes = Recipe::factory(50)->make()->map(function ($recipe) use ($allUsers) {
            $recipe->user_id = $allUsers->random()->id;
            $recipe->save();
            return $recipe;
        });

        // ─── 6. Reviews (users review recipes they didn't create) ─────
        // Only verified users can review (mimics the app's behavior)
        $verifiableUsers = $demoUsers->concat($verifiedUsers);
        $reviewedPairs = [];

        foreach ($verifiableUsers as $user) {
            $candidates = $recipes->where('user_id', '!=', $user->id);
            $toReview = $candidates->random(min(5, $candidates->count()));

            foreach ($toReview as $recipe) {
                $key = $user->id . '-' . $recipe->id;
                if (!isset($reviewedPairs[$key])) {
                    $reviewedPairs[$key] = true;
                    Review::factory()->create([
                        'user_id'   => $user->id,
                        'recipe_id' => $recipe->id,
                        'rating'    => rand(3, 5),
                    ]);
                }
            }
        }

        // ─── 7. Favorites ─────────────────────────────────────────────
        foreach ($allUsers as $user) {
            $toFavorite = $recipes->random(min(6, $recipes->count()));
            foreach ($toFavorite as $recipe) {
                try {
                    $user->favorites()->attach($recipe->id);
                } catch (\Exception $e) {
                    // Ignore duplicate favorites
                }
            }
        }
    }
}
