<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    protected $fillable = [
        'exam_category_id',
        'question_category_id',
        'title',
        'slug',
        'type',
        'scoring_system',
        'description',
        'duration_minutes',
        'max_attempts',
        'total_questions',
        'start_time',
        'end_time',
        'is_published',
    ];

    public function examCategory()
    {
        return $this->belongsTo(ExamCategory::class);
    }

    public function questions()
    {
        return $this->belongsToMany(Question::class, 'test_questions', 'test_id', 'question_id');
    }

    public function attempts()
    {
        return $this->hasMany(Attempt::class, 'tests_id');
    }
}
