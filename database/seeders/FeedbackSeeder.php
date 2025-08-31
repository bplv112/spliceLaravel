<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FeedbackItem;
use App\Models\User;
use App\Models\FeedbackCategory;

class FeedbackSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $categories = FeedbackCategory::all();

        if ($users->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $feedbackItems = [
            [
                'title' => 'Login page is too slow',
                'description' => 'The login page takes more than 5 seconds to load, which is causing users to abandon the login process. This is affecting our user retention rates.',
                'category_id' => $categories->where('name', 'Performance')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'open',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'title' => 'Add dark mode support',
                'description' => 'Many users have requested a dark mode option for better visibility in low-light environments. This would improve the overall user experience significantly.',
                'category_id' => $categories->where('name', 'Feature Request')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'in_progress',
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(2),
            ],
            [
                'title' => 'Mobile app crashes on iOS 17',
                'description' => 'The mobile app crashes immediately when opened on devices running iOS 17. This is affecting all users with the latest iOS update.',
                'category_id' => $categories->where('name', 'Bug Report')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'resolved',
                'created_at' => now()->subDays(15),
                'updated_at' => now()->subDays(1),
            ],
            [
                'title' => 'Improve search functionality',
                'description' => 'The current search feature only searches titles. It would be much more useful if it could also search through descriptions and comments.',
                'category_id' => $categories->where('name', 'Improvement')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'open',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'title' => 'Button colors are hard to see',
                'description' => 'The submit and cancel buttons use colors that are difficult to distinguish for users with color blindness. We should improve the contrast.',
                'category_id' => $categories->where('name', 'UI/UX')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'open',
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(7),
            ],
            [
                'title' => 'Add export to PDF feature',
                'description' => 'Users need to export their feedback reports to PDF format for sharing with stakeholders and for record keeping.',
                'category_id' => $categories->where('name', 'Feature Request')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'in_progress',
                'created_at' => now()->subDays(12),
                'updated_at' => now()->subDays(4),
            ],
            [
                'title' => 'Database connection timeout',
                'description' => 'During peak hours, the application experiences database connection timeouts, causing users to lose their work.',
                'category_id' => $categories->where('name', 'Performance')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'resolved',
                'created_at' => now()->subDays(20),
                'updated_at' => now()->subDays(5),
            ],
            [
                'title' => 'Update API documentation',
                'description' => 'The current API documentation is outdated and missing several new endpoints. This is causing confusion for developers integrating with our API.',
                'category_id' => $categories->where('name', 'Documentation')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'closed',
                'created_at' => now()->subDays(25),
                'updated_at' => now()->subDays(8),
            ],
            [
                'title' => 'Add notification system',
                'description' => 'Users should receive notifications when their feedback status changes or when someone comments on their feedback.',
                'category_id' => $categories->where('name', 'Feature Request')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'open',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'title' => 'Improve form validation messages',
                'description' => 'The current validation error messages are not user-friendly. They should be more descriptive and helpful to guide users.',
                'category_id' => $categories->where('name', 'UI/UX')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'in_progress',
                'created_at' => now()->subDays(8),
                'updated_at' => now()->subDays(3),
            ],
            [
                'title' => 'Add bulk actions for feedback',
                'description' => 'Administrators need the ability to perform bulk actions like changing status or deleting multiple feedback items at once.',
                'category_id' => $categories->where('name', 'Feature Request')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'open',
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(6),
            ],
            [
                'title' => 'Fix email notification delays',
                'description' => 'Email notifications are being delayed by up to 30 minutes, which is causing users to miss important updates.',
                'category_id' => $categories->where('name', 'Bug Report')->first()->id,
                'user_id' => $users->random()->id,
                'status' => 'resolved',
                'created_at' => now()->subDays(18),
                'updated_at' => now()->subDays(6),
            ],
        ];

        foreach ($feedbackItems as $item) {
            FeedbackItem::create($item);
        }
    }
}
