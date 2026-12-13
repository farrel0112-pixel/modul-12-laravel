<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            [
                'code' => 'FE',
                'name' => 'Frontend Developer',
                'description' => 'Bertanggung jawab mengembangkan tampilan aplikasi.'
            ],
            [
                'code' => 'BE',
                'name' => 'Backend Developer',
                'description' => 'Bertanggung jawab mengembangkan sistem aplikasi.'
            ],
            [
                'code' => 'SA',
                'name' => 'System Analyst',
                'description' => 'Bertanggung jawab menganalisis kebutuhan sistem.'
            ],
        ];

        foreach ($positions as $position) {
            DB::table('positions')->updateOrInsert(
                ['code' => $position['code']],
                [
                    'name' => $position['name'],
                    'description' => $position['description'],
                    'updated_at' => now(),
                ]
            );
        }
    }
}
