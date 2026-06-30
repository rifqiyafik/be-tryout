<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionDiscussion extends Model
{
    protected $fillable = ['question_id', 'user_id', 'parent_id', 'comment_text'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(QuestionDiscussion::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(QuestionDiscussion::class, 'parent_id');
    }
}
