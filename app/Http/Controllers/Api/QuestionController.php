<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class QuestionController extends Controller
{
    #[OA\Get(
        path: '/api/exams/{testId}/questions',
        operationId: 'getQuestionsList',
        summary: 'Mendapatkan daftar Soal dari sebuah Tryout/Exam (lengkap dengan opsi jawaban)',
        security: [['bearerAuth' => []]],
        tags: ['Soal (Questions)'],
        parameters: [
            new OA\Parameter(name: 'testId', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 10))
        ]
    )]
    #[OA\Response(response: 200, description: 'Daftar soal berhasil diambil')]
    public function index(Request $request, $testId)
    {
        $test = \App\Models\Test::findOrFail($testId);
        $perPage = $request->input('per_page', 10);

        // Menarik soal melalui relasi many-to-many (test_questions pivot table)
        $questions = $test->questions()
            ->with(['options', 'category'])
            ->paginate($perPage);

        return response()->json($questions, 200);
    }

    #[OA\Post(
        path: '/api/exams/{testId}/questions',
        operationId: 'createQuestion',
        summary: 'Membuat Soal Baru dan langsung menautkannya ke Tryout',
        security: [['bearerAuth' => []]],
        tags: ['Soal (Questions)'],
        parameters: [
            new OA\Parameter(name: 'testId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['question_text', 'question_category_id', 'exam_category_id'],
            properties: [
                new OA\Property(property: 'question_text', type: 'string', example: 'Berapakah nilai dari 2 + 2?'),
                new OA\Property(property: 'exam_category_id', type: 'integer', example: 1),
                new OA\Property(property: 'question_category_id', type: 'integer', example: 1),
                new OA\Property(property: 'question_image', type: 'string', nullable: true, example: null),
                new OA\Property(property: 'explanation_text', type: 'string', nullable: true, example: 'Karena 2+2=4'),
                new OA\Property(property: 'difficulty', type: 'string', example: 'medium'),
                new OA\Property(property: 'score', type: 'integer', example: 5),
                new OA\Property(property: 'question_order', type: 'integer', example: 1)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Soal berhasil dibuat')]
    public function store(Request $request, $testId)
    {
        $validated = $request->validate([
            'question_text'       => 'required|string',
            'exam_category_id'    => 'required|exists:exam_categories,id',
            'question_category_id'=> 'required|exists:question_categories,id',
            'question_image'      => 'nullable|string',
            'explanation_text'    => 'nullable|string',
            'explanation_video_url'=> 'nullable|string',
            'difficulty'          => 'nullable|in:easy,medium,hard',
            'score'               => 'nullable|integer',
            'question_order'      => 'nullable|integer',
        ]);

        $question = \App\Models\Question::create($validated);

        // Tautkan soal ke tryout melalui tabel pivot test_questions
        $order = $request->input('question_order', 1);
        \App\Models\Test::findOrFail($testId)->questions()->attach($question->id, ['question_order' => $order]);

        return response()->json(['message' => 'Soal berhasil dibuat', 'question' => $question->load('options')], 201);
    }

    #[OA\Get(
        path: '/api/questions/{id}',
        operationId: 'getQuestionDetail',
        summary: 'Mendapatkan detail satu Soal beserta opsinya',
        security: [['bearerAuth' => []]],
        tags: ['Soal (Questions)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Detail soal berhasil diambil')]
    public function show($id)
    {
        $question = \App\Models\Question::with(['options', 'category'])->findOrFail($id);
        return response()->json($question, 200);
    }

    #[OA\Put(
        path: '/api/questions/{id}',
        operationId: 'updateQuestion',
        summary: 'Mengubah Soal',
        security: [['bearerAuth' => []]],
        tags: ['Soal (Questions)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'question_text', type: 'string', example: 'Berapakah nilai dari 2+2=...?'),
                new OA\Property(property: 'explanation_text', type: 'string', example: 'Hasilnya adalah 4'),
                new OA\Property(property: 'difficulty', type: 'string', example: 'easy'),
                new OA\Property(property: 'score', type: 'integer', example: 10),
                new OA\Property(property: 'is_active', type: 'boolean', example: true)
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Soal berhasil diubah')]
    public function update(Request $request, $id)
    {
        $question = \App\Models\Question::findOrFail($id);
        $question->update($request->all());
        return response()->json(['message' => 'Soal berhasil diubah', 'question' => $question->load('options')], 200);
    }

    #[OA\Delete(
        path: '/api/questions/{id}',
        operationId: 'deleteQuestion',
        summary: 'Menghapus Soal',
        security: [['bearerAuth' => []]],
        tags: ['Soal (Questions)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Soal berhasil dihapus')]
    public function destroy($id)
    {
        \App\Models\Question::destroy($id);
        return response()->json(['message' => 'Soal berhasil dihapus'], 200);
    }
}
