<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EcoleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nom_ecole'    => $this->faker->unique()->company . ' School',
            'nom_principal'=> $this->faker->name,
            'email_ecole'  => $this->faker->unique()->safeEmail,
            'telephone'    => $this->faker->phoneNumber,
            'adresse'      => $this->faker->address,
            'code_postal'  => $this->faker->postcode,
            'ville'        => $this->faker->city,
            'type_ecole' => $this->faker->randomElement(['publique', 'privee', 'internationale', 'mixte']),
            'status'       => $this->faker->randomElement(['active','inactive','en_attente','suspendue']),
            'user_id'      => 1, // adapte selon ton projet (ex: id d’un admin existant)
        ];
    }
}
