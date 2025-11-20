<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EducationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('educations')->insert([
            [
                'user_id' => 1,
                'school_name' => 'SMK Negeri 1 Jakarta',
                'major' => 'Rekayasa Perangkat Lunak',
                'start_year' => 2016,
                'end_year' => 2019,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 1,
                'school_name' => 'Universitas Indonesia',
                'major' => 'Teknik Informatika',
                'start_year' => 2019,
                'end_year' => 2023,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}