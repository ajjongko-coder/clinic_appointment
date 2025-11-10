<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $doctorId = optional(\App\Models\Doctor::inRandomOrder()->first())->id;
        $patientId = optional(\App\Models\Patient::inRandomOrder()->first())->id;

        return [
            'doctor_id' => $doctorId ?? \App\Models\Doctor::factory()->state(function () {
                $specialtyId = optional(\App\Models\Specialty::inRandomOrder()->first())->id;
                return ['specialty_id' => $specialtyId ?? \App\Models\Specialty::factory()];
            }),
            'patient_id' => $patientId ?? \App\Models\Patient::factory(),
            'scheduled_at' => now()->addDays(fake()->numberBetween(1, 30))->setTime(fake()->numberBetween(8, 16), [0,30][array_rand([0,30])]),
            'status' => 'scheduled',
            'notes' => fake()->sentence(),
        ];
    }
}
