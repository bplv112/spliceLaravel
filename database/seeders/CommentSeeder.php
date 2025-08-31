<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FeedbackComment;
use App\Models\FeedbackItem;
use App\Models\User;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $feedbackItems = FeedbackItem::all();

        if ($users->isEmpty() || $feedbackItems->isEmpty()) {
            return;
        }

        $comments = [
            [
                'content' => 'This is a critical issue that needs immediate attention. **The login performance is affecting our entire user base.**',
                'feedback_item_id' => $feedbackItems->where('title', 'Login page is too slow')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'content' => 'I\'ve been experiencing this issue as well. The page takes forever to load, especially on mobile devices.',
                'feedback_item_id' => $feedbackItems->where('title', 'Login page is too slow')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'content' => 'Great idea! Dark mode would be really helpful for users working in low-light environments. @John Smith, what do you think about this?',
                'feedback_item_id' => $feedbackItems->where('title', 'Add dark mode support')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(9),
                'updated_at' => now()->subDays(9),
            ],
            [
                'content' => 'We\'re currently working on this feature. Expected release date is next month.',
                'feedback_item_id' => $feedbackItems->where('title', 'Add dark mode support')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'content' => 'This has been **fixed** in version 2.1.0. Please update your app from the App Store.',
                'feedback_item_id' => $feedbackItems->where('title', 'Mobile app crashes on iOS 17')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'content' => 'Thank you for the quick fix! The app is working perfectly now.',
                'feedback_item_id' => $feedbackItems->where('title', 'Mobile app crashes on iOS 17')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subHours(12),
                'updated_at' => now()->subHours(12),
            ],
            [
                'content' => 'This would be a huge improvement! Currently, I have to manually search through each feedback item.',
                'feedback_item_id' => $feedbackItems->where('title', 'Improve search functionality')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'content' => 'I agree with @Sarah Johnson. The current search is too limited. We need full-text search capabilities.',
                'feedback_item_id' => $feedbackItems->where('title', 'Improve search functionality')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
            [
                'content' => 'This is an important accessibility issue. We should prioritize this for our next release.',
                'feedback_item_id' => $feedbackItems->where('title', 'Button colors are hard to see')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(6),
            ],
            [
                'content' => 'I\'m colorblind and this is a real problem for me. The current contrast ratio doesn\'t meet WCAG guidelines.',
                'feedback_item_id' => $feedbackItems->where('title', 'Button colors are hard to see')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'content' => 'PDF export would be perfect for our monthly reports. This is a must-have feature.',
                'feedback_item_id' => $feedbackItems->where('title', 'Add export to PDF feature')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(11),
                'updated_at' => now()->subDays(11),
            ],
            [
                'content' => 'We\'re implementing this feature now. It will include customizable templates and branding options.',
                'feedback_item_id' => $feedbackItems->where('title', 'Add export to PDF feature')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'content' => 'This timeout issue is causing data loss. We need to implement better error handling and auto-save functionality.',
                'feedback_item_id' => $feedbackItems->where('title', 'Database connection timeout')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(19),
                'updated_at' => now()->subDays(19),
            ],
            [
                'content' => '**Issue resolved** - We\'ve implemented connection pooling and increased the timeout limits. The system should be much more stable now.',
                'feedback_item_id' => $feedbackItems->where('title', 'Database connection timeout')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'content' => 'The documentation is indeed outdated. I spent hours trying to figure out the new API endpoints.',
                'feedback_item_id' => $feedbackItems->where('title', 'Update API documentation')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(24),
                'updated_at' => now()->subDays(24),
            ],
            [
                'content' => 'Documentation has been updated and is now available at our new developer portal.',
                'feedback_item_id' => $feedbackItems->where('title', 'Update API documentation')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(8),
                'updated_at' => now()->subDays(8),
            ],
            [
                'content' => 'Real-time notifications would be amazing! I often miss important updates because I don\'t check the platform regularly.',
                'feedback_item_id' => $feedbackItems->where('title', 'Add notification system')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(6),
            ],
            [
                'content' => 'I\'d love to see email notifications, push notifications, and maybe even Slack integration.',
                'feedback_item_id' => $feedbackItems->where('title', 'Add notification system')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subHours(4),
                'updated_at' => now()->subHours(4),
            ],
            [
                'content' => 'The current error messages are too technical. Users need simple, actionable guidance.',
                'feedback_item_id' => $feedbackItems->where('title', 'Improve form validation messages')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(7),
            ],
            [
                'content' => 'We\'re working on making the validation messages more user-friendly. @Emily Davis, could you help us test the new messages?',
                'feedback_item_id' => $feedbackItems->where('title', 'Improve form validation messages')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(3),
            ],
            [
                'content' => 'Bulk actions would save us so much time! Currently, we have to update each feedback item individually.',
                'feedback_item_id' => $feedbackItems->where('title', 'Add bulk actions for feedback')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'content' => 'This is a great idea for administrators. We should also consider bulk export functionality.',
                'feedback_item_id' => $feedbackItems->where('title', 'Add bulk actions for feedback')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'content' => 'The email delays are causing confusion. Users think their feedback isn\'t being processed.',
                'feedback_item_id' => $feedbackItems->where('title', 'Fix email notification delays')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(17),
                'updated_at' => now()->subDays(17),
            ],
            [
                'content' => '**Fixed** - We\'ve optimized the email queue and implemented better monitoring. Notifications should now be sent within 2-3 minutes.',
                'feedback_item_id' => $feedbackItems->where('title', 'Fix email notification delays')->first()->id,
                'user_id' => $users->random()->id,
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(6),
            ],
        ];

        foreach ($comments as $comment) {
            // Extract mentions from content
            preg_match_all('/@(\w+)/', $comment['content'], $matches);
            $mentions = [];
            if (!empty($matches[1])) {
                $usernames = $matches[1];
                $mentionedUsers = $users->whereIn('name', $usernames)->pluck('id')->toArray();
                $mentions = $mentionedUsers;
            }

            FeedbackComment::create([
                'content' => $comment['content'],
                'feedback_item_id' => $comment['feedback_item_id'],
                'user_id' => $comment['user_id'],
                'mentions' => $mentions,
                'created_at' => $comment['created_at'],
                'updated_at' => $comment['updated_at'],
            ]);
        }

        // Add some nested replies to demonstrate the functionality
        $parentComments = FeedbackComment::whereNull('parent_id')->take(3)->get();
        
        foreach ($parentComments as $parentComment) {
            // Add 1-2 replies to each parent comment
            $replyCount = rand(1, 2);
            for ($i = 0; $i < $replyCount; $i++) {
                $replyContent = [
                    "Thanks for the feedback, @{$parentComment->user->name}! I'll look into this.",
                    "I agree with @{$parentComment->user->name}. This is definitely important.",
                    "Great point, @{$parentComment->user->name}. We should prioritize this.",
                    "I've been experiencing the same issue, @{$parentComment->user->name}.",
                ];
                
                FeedbackComment::create([
                    'content' => $replyContent[array_rand($replyContent)],
                    'feedback_item_id' => $parentComment->feedback_item_id,
                    'user_id' => $users->random()->id,
                    'parent_id' => $parentComment->id,
                    'mentions' => [$parentComment->user_id],
                    'created_at' => now()->subDays(rand(1, 5)),
                    'updated_at' => now()->subDays(rand(1, 5)),
                ]);
            }
        }
    }
}
