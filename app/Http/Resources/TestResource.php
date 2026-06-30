<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'exam_category_id' => $this->exam_category_id,
            'exam_category_name' => $this->examCategory->name ?? null,
            'title' => $this->title,
            'slug' => $this->slug,
            'type' => $this->type,
            'scoring_system' => $this->scoring_system,
            'description' => $this->description,
            'duration_minutes' => $this->duration_minutes,
            'max_attempts' => $this->max_attempts,
            'total_questions' => $this->total_questions,
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'is_published' => (bool)$this->is_published,
            'created_at' => $this->created_at ? $this->created_at->toDateTimeString() : null,
        ];
    }
}
