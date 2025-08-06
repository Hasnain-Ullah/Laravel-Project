<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class FacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $faker = Faker::create();

    foreach (range(1, 10) as $i) {
        DB::table('faculty')->insert([
            'f_name' => $faker->name,
            'f_gender' => $faker->randomElement(['male', 'female']),
            'f_email' => $faker->unique()->safeEmail,
            'password' => Hash::make('password'), // hashed password
            'contact_number' => '03' . rand(100000000, 999999999),
            'courses' => json_encode($faker->randomElements(['Math', 'Physics', 'CS', 'Biology'], 2)),
            'f_level' => $faker->randomElement(['undergraduate', 'postgraduate', 'phd']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    }
}
