<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->name(),  // CORRECCIÓ: canviar 'name' per 'first_name'
            'last_name' => fake()->lastName(),  // CORRECCIÓ: canviar 'lastName' per 'last_name'
            'dni' => fake()->unique()->regexify('[0-9]{8}[A-Z]'),
            'phone' => fake()->unique()->regexify('[0-9]{9}'),
            'email' => fake()->unique()->safeEmail(),
            'password' => Hash::make('12345678'),
            'role_id' => Role::where('name', 'visitant')->value('id'),
        ];
    }
}
