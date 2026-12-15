<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ContactMessage> */
class ContactMessageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '0612345678',
            'subject' => 'Question sur une taille',
            'message' => 'Bonjour, est-ce que le pyjama en satin taille grand ? Merci.',
        ];
    }
}
