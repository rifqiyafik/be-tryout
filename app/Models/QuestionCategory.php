<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionCategory extends Model
{
    protected $fillable = ['exam_category_id', 'name', 'slug', 'description'];

    public function examCategory()
    {
        return $this->belongsTo(ExamCategory::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    public function attemptSections()
    {
        return $this->hasMany(AttemptSection::class);
    }
}
