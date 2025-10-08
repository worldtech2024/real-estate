<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Deal>
 */
class DealFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = User::where('role', 'owner')->inRandomOrder()->first();

        $usedCategories = $user->deals()->pluck('category_id')->toArray();
        $category = Category::whereNotIn('id', $usedCategories)->inRandomOrder()->first();

        return [
            'user_id' => $user->id,
            'category_id' => $category ? $category->id : null, // null لو خلصت الكاتيجوريز
            'amount' => $this->faker->randomNumber(5)
        ];
    }
}
