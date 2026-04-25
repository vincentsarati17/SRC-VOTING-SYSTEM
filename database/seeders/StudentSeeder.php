<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('students')->insert([
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'student_number' => '20230001',
                'password' => Hash::make('password'),
            ],
            [
                'first_name' => 'Jane',
                'last_name' => 'Doe',
                'student_number' => '20230002',
                'password' => Hash::make('password'),
            ],
        ]);
    }
}
