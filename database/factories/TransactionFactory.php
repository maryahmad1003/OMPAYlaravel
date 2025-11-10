<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $users = \App\Models\User::factory()->count(2)->create();
        
        return [
            'type' => $this->faker->randomElement(['transfer', 'payment']),
            'amount' => $this->faker->randomFloat(2, 100, 10000),
            'status' => $this->faker->randomElement(['pending', 'completed', 'failed']),
            'sender_id' => $users[0]->id,
            'receiver_id' => $users[1]->id,
            'description' => $this->faker->sentence(),
        ];
    }
}
