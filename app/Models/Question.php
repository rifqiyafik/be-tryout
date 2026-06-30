<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'exam_category_id',
        'question_category_id',
        'question_text',
        'question_image',
        'explanation_text',
        'explanation_video_url',
        'difficulty',
        'score',
        'is_active',
    ];

    public function options()
    {
        return $this->hasMany(QuestionOption::class);
    }

    public function category()
    {
        return $this->belongsTo(QuestionCategory::class, 'question_category_id');
    }

    public function tests()
    {
        return $this->belongsToMany(Test::class, 'test_questions', 'question_id', 'test_id');
    }
}
