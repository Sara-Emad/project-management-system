<?php

namespace Database\Factories;

use App\Models\DeviceToken;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DeviceToken>
 */
class DeviceTokenFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $platform = fake()->randomElement(['android', 'ios', 'web']);

        return [
            'device_id' => fake()->uuid(),
            'token' => fake()->sha256(),
            'user_id' => User::factory(),
            'platform' => $platform,
            'model' => $platform === 'web' ? null : fake()->randomElement(['iPhone 14', 'Samsung Galaxy S23', 'Pixel 7']),
            'brand' => $platform === 'web' ? null : fake()->randomElement(['Apple', 'Samsung', 'Google']),
            'version' => $platform === 'web' ? null : fake()->randomElement(['15.0', '13.0', '14.0']),
            'registered_at' => now(),
        ];
    }
}

