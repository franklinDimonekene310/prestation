<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employe>
 */
class EmployeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'matricule' => $this->faker->numberBetween(137501, 139200),
            'nom' => $this->faker->name(), // Génère une phrase
            'postnom' => $this->faker->firstName(), // Génère une phrase
            'grade' => $this->faker->randomElement(['CC1', 'HQ', 'Q2', 'Q1', 'SQ2']),
            'date_engagement' => $this->faker->dateTimeBetween('2025-05-01', '2025-10-10')->format('Y-m-d'),
            'date_fin_contrat' => $this->faker->dateTimeBetween('2025-09-20', '2025-10-10')->format('Y-m-d'),
            'type_fin_contrat' => $this->faker->randomElement(['RETRAITE', 'FIN CONTRAT', 'LICENCEMENT']) 
        
        ];
    }
}
