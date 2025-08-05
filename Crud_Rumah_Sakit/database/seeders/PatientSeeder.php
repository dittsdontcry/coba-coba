<?php

namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Inisialisasi Faker
        $faker = Faker::create();

        // Generate 10 pasien palsu
        foreach (range(1, 10) as $index) {
            Patient::create([
                'name' => $faker->name, // Nama pasien
                'gender' => $faker->randomElement(['Male', 'Female']), // Jenis kelamin
                'email' => $faker->unique()->safeEmail, // Email unik
                'diagnosis' => $faker->sentence, // Diagnosis
                'admission_date' => $faker->date, // Tanggal masuk
            ]);
        }
    }
}
