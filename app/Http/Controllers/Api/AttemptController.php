<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Test;
use App\Models\Attempt;
use App\Models\AttemptAnswer;
use App\Models\AttemptSection;
use App\Models\QuestionOption;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class AttemptController extends Controller
{
    #[OA\Post(
        path: '/api/exams/{testId}/attempt',
        operationId: 'startAttempt',
        summary: 'Mulai Ujian / Tryout',
        security: [['bearerAuth' => []]],
        tags: ['Ujian (Attempt)'],
        parameters: [
            new OA\Parameter(name: 'testId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 201, description: 'Ujian dimulai')]
    #[OA\Response(response: 400, description: 'Ujian tidak dapat dimulai')]
    public function start(Request $request, $testId)
    {
        $user = $request->user();
        $test = Test::findOrFail($testId);

        // Periksa Ujian Live Tryout
        if ($test->start_time && now()->lt($test->start_time)) {
            return response()->json(['message' => 'Tryout ini belum dimulai.'], 400);
        }
        if ($test->end_time && now()->gt($test->end_time)) {
            return response()->json(['message' => 'Tryout ini sudah berakhir.'], 400);
        }

        $attemptsCount = Attempt::where('user_id', $user->id)
                                ->where('tests_id', $test->id)
                                ->count();

        if ($attemptsCount >= $test->max_attempts) {
            return response()->json(['message' => 'Anda telah mencapai batas maksimum percobaan.'], 400);
        }

        $attempt = Attempt::create([
            'user_id' => $user->id,
            'tests_id' => $test->id,
            'attempts_number' => $attemptsCount + 1,
            'status' => 'ongoing',
            'started_at' => now(),
        ]);

        return response()->json(['message' => 'Ujian dimulai.', 'attempt' => $attempt], 201);
    }

    #[OA\Post(
        path: '/api/attempts/{attemptId}/submit',
        operationId: 'submitAttempt',
        summary: 'Submit Jawaban Ujian',
        security: [['bearerAuth' => []]],
        tags: ['Ujian (Attempt)'],
        parameters: [
            new OA\Parameter(name: 'attemptId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['answers'],
            properties: [
                new OA\Property(
                    property: 'answers',
                    type: 'array',
                    items: new OA\Items(
                        type: 'object',
                        properties: [
                            new OA\Property(property: 'question_id', type: 'integer', example: 1),
                            new OA\Property(property: 'selected_option_id', type: 'integer', example: 2),
                            new OA\Property(property: 'time_spent', type: 'integer', example: 30),
                            new OA\Property(property: 'is_flagged', type: 'boolean', example: false)
                        ]
                    )
                )
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Ujian selesai')]
    public function submit(Request $request, $attemptId)
    {
        $user = $request->user();
        $attempt = Attempt::where('id', $attemptId)->where('user_id', $user->id)->firstOrFail();

        if ($attempt->status !== 'ongoing') {
            return response()->json(['message' => 'Ujian ini sudah diselesaikan.'], 400);
        }

        $request->validate([
            'answers' => 'required|array', // format: [{'question_id': 1, 'selected_option_id': 2, 'time_spent': 30, 'is_flagged': false}]
        ]);

        $answers = $request->input('answers');
        $totalScore = 0;
        $sectionMetrics = [];

        foreach ($answers as $ans) {
            $questionId = $ans['question_id'];
            $optionId = $ans['selected_option_id'] ?? null;
            $timeSpent = $ans['time_spent'] ?? 0;
            $isFlagged = $ans['is_flagged'] ?? false;

            $option = null;
            $isCorrect = false;
            $score = 0;

            if ($optionId) {
                $option = QuestionOption::where('id', $optionId)->where('question_id', $questionId)->first();
                if ($option) {
                    $isCorrect = $option->is_correct;
                    $score = $option->score_value;
                }
            }

            AttemptAnswer::create([
                'attempt_id' => $attempt->id,
                'question_id' => $questionId,
                'question_option_id' => $optionId,
                'is_correct' => $isCorrect,
                'is_flagged' => $isFlagged,
                'score' => $score,
                'time_spent_seconds' => $timeSpent,
                'answered_at' => now(),
            ]);

            $totalScore += $score;

            $question = \App\Models\Question::find($questionId);
            if ($question) {
                $catId = $question->question_category_id;
                if (!isset($sectionMetrics[$catId])) {
                    $sectionMetrics[$catId] = ['score' => 0, 'time' => 0];
                }
                $sectionMetrics[$catId]['score'] += $score;
                $sectionMetrics[$catId]['time'] += $timeSpent;
            }
        }

        foreach ($sectionMetrics as $catId => $metric) {
            AttemptSection::create([
                'attempt_id' => $attempt->id,
                'question_category_id' => $catId,
                'score' => $metric['score'],
                'time_spent_seconds' => $metric['time'],
                'answered_at' => now()
            ]);
        }

        // Hitung kelulusan
        $test = Test::with('examCategory.passingGrades')->find($attempt->tests_id);
        $isPassed = false;
        if ($test && $test->examCategory->passingGrades->count() > 0) {
            $minScore = $test->examCategory->passingGrades->first()->score_minimum;
            $isPassed = $totalScore >= $minScore;
        }

        $attempt->status = 'completed';
        $attempt->finished_at = now();
        $attempt->totals_score = $totalScore;
        $attempt->duration_seconds = now()->diffInSeconds($attempt->started_at);
        $attempt->passed = $isPassed;
        $attempt->save();

        return response()->json([
            'message' => 'Ujian selesai.',
            'attempt' => $attempt->load('sections.questionCategory')
        ], 200);
    }

    #[OA\Get(
        path: '/api/attempts/{attemptId}/results',
        operationId: 'attemptResults',
        summary: 'Lihat Hasil Ujian',
        security: [['bearerAuth' => []]],
        tags: ['Ujian (Attempt)'],
        parameters: [
            new OA\Parameter(name: 'attemptId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Hasil Ujian')]
    public function results($attemptId)
    {
        $attempt = Attempt::with([
            'test.examCategory',
            'sections.questionCategory',
            'answers.question.options', // Mengembalikan jawaban benar & pembahasan lengkap
            'answers.option'
        ])->findOrFail($attemptId);

        return response()->json($attempt, 200);
    }
}
