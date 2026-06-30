<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attempt extends Model
{
    protected $fillable = [
        'user_id',
        'tests_id',
        'attempts_number',
        'status',
        'started_at',
        'finished_at',
        'duration_seconds',
        'totals_score',
        'passed',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function test()
    {
        return $this->belongsTo(Test::class, 'tests_id');
    }

    public function answers()
    {
        return $this->hasMany(AttemptAnswer::class);
    }

    public function sections()
    {
        return $this->hasMany(AttemptSection::class);
    }
}
