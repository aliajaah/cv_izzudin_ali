<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SkillSeeder extends Seeder
{
    /**
     * Jalankan proses seeding data ke tabel skills.
     */
    public function run(): void
    {
        DB::table('skills')->insert([
            [
                'user_id'    => 1,
                'skill_name' => 'HTML',
                'level'      => 'Expert',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'user_id'    => 1,
                'skill_name' => 'CSS',
                'level'      => 'Advanced',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'user_id'    => 1,
                'skill_name' => 'Laravel',
                'level'      => 'Intermediate',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'user_id'    => 1,
                'skill_name' => 'JavaScript',
                'level'      => 'Intermediate',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}