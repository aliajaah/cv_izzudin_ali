<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Ali',
            'email' => 'ali@example.com',
            'phone' => '08123456789',
            'address' => 'Jakarta',
            'birth_date' => '2000-05-10',
            'about' => 'Web developer yang suka membangun antarmuka menarik dan fungsional.',
            'photo' => 'uploads/profile/ali.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}