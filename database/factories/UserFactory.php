<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'phone' => '01' . $this->faker->randomElement(['0', '1', '2', '5']) . $this->faker->numerify('########'),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('12345678'),
            'role' => $this->faker->randomElement(['owner', 'company', 'user', 'office', 'marketer', 'bankEmployee']),
            // 'status' => 'active',
            'is_verify' => true,
            'otp' => '123456',
            'city' => 'Sohag',
            'region' => 'Akmiem',
            'neighborhood' => 'om hashem',
        ];
    }
}
