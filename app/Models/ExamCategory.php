<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamCategory extends Model
{
    protected $fillable = ['name', 'slug', 'description'];

    public function tests()
    {
        return $this->hasMany(Test::class);
    }

    public function passingGrades()
    {
        return $this->hasMany(PassingGrade::class, 'exam_category_id');
    }
}
