<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{User, Specialty, Doctor, Patient, Appointment};

class DemoSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		// Create an API user
		User::query()->firstOrCreate(
			['email' => 'demo@example.com'],
			['name' => 'Demo User', 'password' => 'password']
		);

		// Create 10 additional users for API testing
		User::factory()->count(10)->create();

		$names = ['Cardiology','Dermatology','Pediatrics','Orthopedics','Neurology','ENT'];
		foreach ($names as $name) {
			Specialty::query()->firstOrCreate(['name' => $name], ['description' => $name.' services']);
		}

		for ($i = 0; $i < 10; $i++) {
			Doctor::create([
				'name' => fake()->name(),
				'email' => fake()->unique()->safeEmail(),
				'phone' => fake()->phoneNumber(),
				'specialty_id' => Specialty::inRandomOrder()->first()->id,
			]);
		}
		Patient::factory()->count(20)->create();
		Appointment::factory()->count(30)->create();
	}
}
