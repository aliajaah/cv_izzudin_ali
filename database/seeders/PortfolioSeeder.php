<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('portfolios')->insert([
            [
                'user_id' => 1,
                'title' => 'Website Portofolio Pribadi',
                'description' => 'Dibuat menggunakan Laravel, TailwindCSS, dan Alpine.js',
                'image' => 'uploads/portfolio/portofolio1.png',
                'link' => 'https://example.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}