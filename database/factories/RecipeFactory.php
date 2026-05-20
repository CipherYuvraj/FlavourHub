<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class RecipeFactory extends Factory
{
    private static array $difficulties = ['Easy', 'Medium', 'Hard'];
    private static int $index = 0;

    private static array $recipes = [
        ['title' => 'Creamy Truffle Pasta',           'cuisine' => 'Italian',       'image' => 'https://images.unsplash.com/photo-1555949258-eb67b1ef0ceb?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Herb-Crusted Rack of Lamb',      'cuisine' => 'French',        'image' => 'https://images.unsplash.com/photo-1514516816566-de580c621376?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Summer Quinoa Salad',             'cuisine' => 'Mediterranean', 'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Spicy Thai Green Curry',          'cuisine' => 'Thai',          'image' => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Authentic Margherita Pizza',      'cuisine' => 'Italian',       'image' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Chocolate Lava Cake',             'cuisine' => 'French',        'image' => 'https://images.unsplash.com/photo-1506084868230-bb9d95c24759?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Grilled Salmon with Lemon Butter','cuisine' => 'American',      'image' => 'https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Beef Tacos with Mango Salsa',     'cuisine' => 'Mexican',       'image' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Mushroom Risotto',                'cuisine' => 'Italian',       'image' => 'https://images.unsplash.com/photo-1476124369491-e7addf5db371?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Avocado Toast with Poached Egg',  'cuisine' => 'American',      'image' => 'https://images.unsplash.com/photo-1541519227354-08fa5d50c820?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Classic French Onion Soup',       'cuisine' => 'French',        'image' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Honey Garlic Shrimp',             'cuisine' => 'Asian',         'image' => 'https://images.unsplash.com/photo-1565680018434-b2d02869e046?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Tropical Acai Bowl',              'cuisine' => 'American',      'image' => 'https://images.unsplash.com/photo-1590301157890-4810ed352733?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Lemon Herb Roasted Chicken',      'cuisine' => 'American',      'image' => 'https://images.unsplash.com/photo-1598103442097-8b74394b95c2?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Butternut Squash Soup',           'cuisine' => 'American',      'image' => 'https://images.unsplash.com/photo-1476718406336-bb5a9690ee2a?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Miso Glazed Eggplant',            'cuisine' => 'Japanese',      'image' => 'https://images.unsplash.com/photo-1559181567-c3190e197f5d?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Shakshuka with Feta',             'cuisine' => 'Mediterranean', 'image' => 'https://images.unsplash.com/photo-1590301157284-57e83c235cd7?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Pad Thai Noodles',                'cuisine' => 'Thai',          'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Beef Wellington',                 'cuisine' => 'French',        'image' => 'https://images.unsplash.com/photo-1606512189483-5e58f1e30e1f?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Tiramisu',                        'cuisine' => 'Italian',       'image' => 'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Chicken Tikka Masala',            'cuisine' => 'Indian',        'image' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Poke Bowl',                       'cuisine' => 'Asian',         'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Cacio e Pepe',                    'cuisine' => 'Italian',       'image' => 'https://images.unsplash.com/photo-1612874742237-6526221588e3?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Eggs Benedict',                   'cuisine' => 'American',      'image' => 'https://images.unsplash.com/photo-1608039829572-78524f79c4c7?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'French Crepes',                   'cuisine' => 'French',        'image' => 'https://images.unsplash.com/photo-1519676867240-f03562e64548?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Caprese Salad',                   'cuisine' => 'Italian',       'image' => 'https://images.unsplash.com/photo-1592417817098-8fd3d9eb14a5?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Lamb Biryani',                    'cuisine' => 'Indian',        'image' => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Pulled Pork BBQ',                 'cuisine' => 'American',      'image' => 'https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Ramen Bowl',                      'cuisine' => 'Japanese',      'image' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Tagliatelle Bolognese',           'cuisine' => 'Italian',       'image' => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Lentil Dal',                      'cuisine' => 'Indian',        'image' => 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Paella Valenciana',               'cuisine' => 'Mediterranean', 'image' => 'https://images.unsplash.com/photo-1534080564583-6be75777b70a?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Beef Stroganoff',                 'cuisine' => 'American',      'image' => 'https://images.unsplash.com/photo-1600335895229-6e75511892c8?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Sushi Platter',                   'cuisine' => 'Japanese',      'image' => 'https://images.unsplash.com/photo-1617196034738-26c5f7c977ce?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Gazpacho',                        'cuisine' => 'Mediterranean', 'image' => 'https://images.unsplash.com/photo-1551326844-4df70f78d0e9?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Smoked Salmon Bagel',             'cuisine' => 'American',      'image' => 'https://images.unsplash.com/photo-1485962398705-ef6a13c41e8f?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Cheese Soufflé',                  'cuisine' => 'French',        'image' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Minestrone Soup',                 'cuisine' => 'Italian',       'image' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Moussaka',                        'cuisine' => 'Greek',         'image' => 'https://images.unsplash.com/photo-1574484284002-952d92456975?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Pho Bo',                          'cuisine' => 'Asian',         'image' => 'https://images.unsplash.com/photo-1503764654157-72d979d9af2f?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Chia Pudding',                    'cuisine' => 'American',      'image' => 'https://images.unsplash.com/photo-1541519227354-08fa5d50c820?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Veggie Buddha Bowl',              'cuisine' => 'American',      'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Peking Duck',                     'cuisine' => 'Asian',         'image' => 'https://images.unsplash.com/photo-1611270629569-8b357cb88da9?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Creme Brulee',                    'cuisine' => 'French',        'image' => 'https://images.unsplash.com/photo-1470124182917-cc6e71b22ecc?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Baklava',                         'cuisine' => 'Mediterranean', 'image' => 'https://images.unsplash.com/photo-1598110750624-207050c4d4eb?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Lobster Bisque',                  'cuisine' => 'French',        'image' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Honey Glazed Salmon',             'cuisine' => 'Asian',         'image' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Pan-Seared Duck Breast',          'cuisine' => 'French',        'image' => 'https://images.unsplash.com/photo-1559847844-5315695dadae?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Roasted Vegetable Tart',          'cuisine' => 'French',        'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=800&auto=format&fit=crop&q=80'],
        ['title' => 'Mango Sticky Rice',               'cuisine' => 'Thai',          'image' => 'https://images.unsplash.com/photo-1611599537845-1c7aca0091c0?w=800&auto=format&fit=crop&q=80'],
    ];

    public function definition(): array
    {
        $recipe = self::$recipes[self::$index % count(self::$recipes)];
        self::$index++;

        $ingredients = [];
        $instructions = [];

        switch ($recipe['cuisine']) {
            case 'Italian':
                $ingredients = ['400g pasta or arborio rice', '2 tbsp olive oil', '3 cloves garlic, minced', '1 cup parmesan cheese, grated', '1/2 cup heavy cream or tomato sauce', 'Fresh basil leaves', '1 tsp salt and black pepper', '200g mushrooms or pancetta'];
                $instructions = ['Boil water in a large pot and add salt.', 'Cook the pasta or rice until al dente.', 'In a separate pan, heat olive oil and sauté garlic.', 'Add the main ingredients and cook until tender.', 'Mix everything together and stir in the cheese.', 'Garnish with fresh basil and serve hot.'];
                break;
            case 'French':
                $ingredients = ['200g butter', '1 cup heavy cream', '4 fresh eggs', '500g fine flour', '2 sprigs fresh thyme', '1 cup white wine', '2 shallots, finely diced', 'Salt and white pepper to taste'];
                $instructions = ['Melt butter in a heavy-bottomed pan over low heat.', 'Whisk ingredients gently until smooth.', 'Simmer with herbs and white wine until reduced by half.', 'Season delicately with salt and white pepper.', 'Bake in a preheated oven at 350°F (175°C) until golden.', 'Let rest before plating beautifully.'];
                break;
            case 'Asian':
            case 'Japanese':
            case 'Thai':
                $ingredients = ['2 cups jasmine or sushi rice', '2 tbsp soy sauce', '1 tbsp sesame oil', '1 inch fresh ginger, grated', '3 spring onions, chopped', '200g tofu or thinly sliced beef', '1 tbsp chili paste', '1 lime, juiced'];
                $instructions = ['Rinse the rice well and cook until fluffy.', 'Mix soy sauce, sesame oil, and ginger to create a marinade.', 'Stir-fry the protein and vegetables in a hot wok.', 'Add the cooked rice and toss over high heat.', 'Squeeze fresh lime juice over the top.', 'Garnish with spring onions and serve immediately.'];
                break;
            case 'American':
            case 'Mexican':
                $ingredients = ['500g ground beef or chicken breast', '4 burger buns or wraps', '1 cup cheddar cheese, shredded', '1 red onion, sliced', '2 tomatoes, sliced', 'Lettuce leaves', '3 tbsp BBQ sauce or mayonnaise', '1 tsp smoked paprika'];
                $instructions = ['Preheat the grill to medium-high heat.', 'Season the meat with paprika, salt, and pepper.', 'Grill until fully cooked and beautifully charred.', 'Toast the buns lightly on the grill.', 'Assemble with cheese, veggies, and sauce.', 'Serve warm with a side of crispy fries.'];
                break;
            case 'Mediterranean':
            case 'Greek':
                $ingredients = ['1 cup quinoa or couscous', '200g feta cheese, crumbled', '1 cup kalamata olives', '2 cucumbers, diced', '3 tomatoes, chopped', '1/4 cup extra virgin olive oil', '1 lemon, juiced', '1 tsp dried oregano'];
                $instructions = ['Cook the base grain and let it cool to room temperature.', 'Chop all fresh vegetables into bite-sized pieces.', 'Whisk olive oil, lemon juice, and oregano for the dressing.', 'Toss the grain, vegetables, and olives together.', 'Top generously with crumbled feta cheese.', 'Serve chilled or at room temperature as a refreshing dish.'];
                break;
            case 'Indian':
                $ingredients = ['1 cup basmati rice', '500g chicken or chickpeas', '1 large onion, finely chopped', '3 tbsp curry powder or garam masala', '1 cup coconut milk', '400g diced tomatoes', '2 cloves garlic, minced', 'Fresh cilantro for garnish'];
                $instructions = ['Sauté onions and garlic in a pan until golden brown.', 'Stir in the spices and toast until fragrant.', 'Add the main ingredient and coat well in spices.', 'Pour in the tomatoes and coconut milk.', 'Simmer on low heat for 20-30 minutes until tender.', 'Serve hot over steamed basmati rice with a garnish of cilantro.'];
                break;
            default:
                $ingredients = ['2 cups all-purpose flour', '1 tsp salt', '1 tbsp sugar', '1 cup water', '2 tbsp vegetable oil', '1/2 tsp baking powder'];
                $instructions = ['Mix all dry ingredients in a large bowl.', 'Slowly add wet ingredients and stir until combined.', 'Knead the dough for 5 minutes.', 'Let it rest for at least 30 minutes.', 'Cook on a hot skillet until golden brown on both sides.', 'Serve warm.'];
                break;
        }

        $safeImages = [
            'https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1476224203421-9ac39bcb3327?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1567620905732-2d1ec7ab7445?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1565557623262-b51c2513a641?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1559181567-c3190e197f5d?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1467003909585-2f8a72700288?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1551326844-4df70f78d0e9?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1476718406336-bb5a9690ee2a?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1598103442097-8b74394b95c2?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1555949258-eb67b1ef0ceb?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1573225342350-16731dd9bf3d?w=800&q=80&fm=jpg',
            'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=800&q=80&fm=jpg',
        ];

        return [
            'user_id'      => User::factory(),
            'title'        => $recipe['title'],
            'slug'         => Str::slug($recipe['title']) . '-' . Str::random(5),
            'description'  => 'A delicious and authentic ' . $recipe['cuisine'] . ' dish that is perfect for any occasion. Enjoy the rich flavors and wonderful aromas of this classic recipe.',
            'ingredients'  => $ingredients,
            'instructions' => $instructions,
            'cooking_time' => fake()->randomElement([15, 20, 25, 30, 45, 60]),
            'difficulty'   => fake()->randomElement(self::$difficulties),
            'cuisine_type' => $recipe['cuisine'],
            'image'        => $safeImages[self::$index % count($safeImages)],
            'likes_count'  => fake()->numberBetween(10, 500),
        ];
    }
}
