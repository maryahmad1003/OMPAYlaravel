<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Merchant>
 */
class MerchantFactory extends Factory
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
            'name' => $this->faker->company(),
            'business_type' => $this->faker->randomElement(['retail', 'service', 'food', 'technology']),
            'registration_number' => $this->faker->unique()->numerify('REG###########'),
            'status' => $this->faker->randomElement(['active', 'pending', 'suspended']),
            'user_id' => $user->id,
        ];
    }
}
