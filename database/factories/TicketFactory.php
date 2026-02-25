<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement([
            'open',
            'in_progress',
            'resolved',
            'rejected'
        ]);

        $created = fake()->dateTimeBetween('-30 days', '-1 hour');

        $completed = in_array($status, ['resolved', 'rejected'])
            ? fake()->dateTimeBetween($created, 'now')
            : null;

        return [

            'user_id' => User::where('role', 'user')
                ->inRandomOrder()
                ->value('id'),

            'code' => 'TCK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),

            'title' => fake()->sentence(),

            'description' => fake()->paragraph(),

            'status' => $status,

            'priority' => fake()->randomElement([
                'low',
                'medium',
                'high',
                'urgent'
            ]),

            'created_at' => $created,

            'updated_at' => $created,

            'completed_at' => $completed,
        ];
    }
}
