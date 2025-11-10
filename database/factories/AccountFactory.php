<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Account>
 */
class AccountFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $user = \App\Models\User::factory()->create();
        
        return [
            'balance' => $this->faker->randomFloat(2, 0, 100000),
            'account_type' => $this->faker->randomElement(['personal', 'business', 'merchant']),
            'status' => $this->faker->randomElement(['active', 'suspended', 'closed']),
            'currency' => 'XOF',
            'user_id' => $user->id,
            'merchant_id' => null,
        ];
    }
}
