<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeedbackCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Bug Report',
                'description' => 'Report issues, errors, or unexpected behavior',
                'color' => '#EF4444',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Feature Request',
                'description' => 'Suggest new features or functionality',
                'color' => '#10B981',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Improvement',
                'description' => 'Suggest improvements to existing features',
                'color' => '#F59E0B',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'UI/UX',
                'description' => 'User interface and user experience feedback',
                'color' => '#8B5CF6',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Performance',
                'description' => 'Performance-related issues or suggestions',
                'color' => '#06B6D4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Documentation',
                'description' => 'Documentation improvements or clarifications',
                'color' => '#84CC16',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('feedback_categories')->insert($categories);
    }
}
