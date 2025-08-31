<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeedbackComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'user_id',
        'feedback_item_id',
        'parent_id',
        'mentions',
    ];

    protected $casts = [
        'mentions' => 'array',
    ];

    protected $appends = [
        'formatted_content',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function feedbackItem(): BelongsTo
    {
        return $this->belongsTo(FeedbackItem::class, 'feedback_item_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(FeedbackComment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(FeedbackComment::class, 'parent_id');
    }

    public function mentionedUsers()
    {
        return User::whereIn('id', $this->mentions ?? [])->get();
    }

    public function getFormattedContentAttribute(): string
    {
        $content = $this->content;
        
        // Basic formatting
        $content = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $content);
        $content = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $content);
        $content = preg_replace('/`(.*?)`/', '<code>$1</code>', $content);
        
        // Convert mentions to links
        if ($this->mentions) {
            $users = User::whereIn('id', $this->mentions)->get();
            foreach ($users as $user) {
                $content = str_replace(
                    '@' . $user->name,
                    '<a href="#" class="text-blue-600 hover:text-blue-800 font-medium">@' . $user->name . '</a>',
                    $content
                );
            }
        }
        
        return nl2br($content);
    }
}
