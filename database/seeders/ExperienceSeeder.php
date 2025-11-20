<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('experiences')->insert([
            [
                'user_id' => 1,
                'title' => 'Magang Web Developer',
                'organization' => 'PT Digital Kreatif',
                'start_year' => 2022,
                'end_year' => 2023,
                'description' => 'Mengembangkan dan memperbaiki fitur website internal menggunakan Laravel dan Vue.js.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'title' => 'Freelance Frontend Developer',
                'organization' => 'Upwork',
                'start_year' => 2023,
                'end_year' => 2025,
                'description' => 'Membuat tampilan web responsif dan animasi interaktif menggunakan TailwindCSS.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}