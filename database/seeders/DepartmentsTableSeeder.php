<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('departments')->insert([
             [
                'dept_name' => 'Computer Science',
                'dept_head' => 'Dr. Amir Akber',
                'dept_faculty' => 'Science & Technology',
                'dept_email' => 'cs@university.edu',
                'dept_contact' => '042-12345678',
                'dept_description' => 'The Department of Computer Science focuses on cutting-edge research and hands-on learning.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'dept_name' => 'Business Administration',
                'dept_head' => 'Dr. Sara Khan',
                'dept_faculty' => 'Business & Economics',
                'dept_email' => 'ba@university.edu',
                'dept_contact' => '042-87654321',
                'dept_description' => 'The Business Administration Department prepares students for leadership roles in business and management.',
                'created_at' => now(),
                'updated_at' => now(),
            ]
            ]);
    }
}
