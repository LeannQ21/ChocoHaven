<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'username' => fake()->unique()->bothify('staff_########'),
            'full_name' => fake()->name(),
            'password' => Str::random(24),
            'avatar' => null,
        ];
    }
}