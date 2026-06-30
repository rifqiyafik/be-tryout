<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PassingGrade extends Model
{
    protected $fillable = [
        'exam_category_id',
        'score_minimum',
        'year',
        'description',
    ];

    public function examCategory()
    {
        return $this->belongsTo(ExamCategory::class);
    }
}
