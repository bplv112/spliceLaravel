<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeedbackCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'color',
    ];

    protected $casts = [
        'color' => 'string',
    ];

    public function feedbackItems(): HasMany
    {
        return $this->hasMany(FeedbackItem::class, 'category_id');
    }
}
