<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Test;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class TestController extends Controller
{
    #[OA\Get(
        path: '/api/exams',
        operationId: 'getExamsList',
        summary: 'Mendapatkan daftar Tryout / Exam',
        security: [['bearerAuth' => []]],
        tags: ['Tryout (Exams)'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', required: false, description: 'Cari Tryout berdasarkan judul', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'category_id', in: 'query', required: false, description: 'Filter berdasarkan ID Kategori Ujian', schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'type', in: 'query', required: false, description: 'Filter berdasarkan tipe (simulasi/latihan)', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Halaman pagination', schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, description: 'Jumlah item per halaman', schema: new OA\Schema(type: 'integer', default: 10))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $query = Test::with('examCategory')->where('is_published', true);

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        if ($request->has('category_id')) {
            $query->where('exam_category_id', $request->category_id);
        }
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $perPage = $request->input('per_page', 10);
        return response()->json($query->paginate($perPage), 200);
    }

    #[OA\Post(
        path: '/api/exams',
        operationId: 'createExam',
        summary: 'Membuat Tryout Baru',
        security: [['bearerAuth' => []]],
        tags: ['Tryout (Exams)']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['title', 'slug', 'exam_category_id', 'type', 'duration_minutes', 'total_questions'],
            properties: [
                new OA\Property(property: 'title', type: 'string', example: 'Tryout SNBT Episode 1'),
                new OA\Property(property: 'slug', type: 'string', example: 'tryout-snbt-episode-1'),
                new OA\Property(property: 'description', type: 'string', example: 'Latihan soal penalaran umum dan matematika.'),
                new OA\Property(property: 'exam_category_id', type: 'integer', example: 1),
                new OA\Property(property: 'question_category_id', type: 'integer', nullable: true, example: null),
                new OA\Property(property: 'type', type: 'string', example: 'simulasi', description: 'simulasi atau latihan'),
                new OA\Property(property: 'scoring_system', type: 'string', example: 'standard', description: 'standard, tkp, irt, atau penalty'),
                new OA\Property(property: 'duration_minutes', type: 'integer', example: 120),
                new OA\Property(property: 'total_questions', type: 'integer', example: 40),
                new OA\Property(property: 'max_attempts', type: 'integer', example: 3),
                new OA\Property(property: 'start_time', type: 'string', format: 'date-time', nullable: true, example: '2026-06-25 08:00:00'),
                new OA\Property(property: 'end_time', type: 'string', format: 'date-time', nullable: true, example: '2026-06-30 23:59:00'),
                new OA\Property(property: 'is_published', type: 'boolean', example: false)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Berhasil')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'               => 'required|string',
            'slug'                => 'required|string|unique:tests,slug',
            'description'         => 'nullable|string',
            'exam_category_id'    => 'required|exists:exam_categories,id',
            'question_category_id'=> 'nullable|exists:question_categories,id',
            'type'                => 'required|in:simulasi,latihan',
            'scoring_system'      => 'nullable|in:standard,tkp,irt,penalty',
            'duration_minutes'    => 'required|integer',
            'total_questions'     => 'required|integer',
            'max_attempts'        => 'nullable|integer',
            'start_time'          => 'nullable|date',
            'end_time'            => 'nullable|date',
            'is_published'        => 'boolean',
        ]);

        $test = Test::create($validated);
        return response()->json(['message' => 'Tryout berhasil dibuat', 'exam' => $test->load('examCategory')], 201);
    }

    #[OA\Get(
        path: '/api/exams/{id}',
        operationId: 'getExamDetail',
        summary: 'Mendapatkan detail Tryout beserta daftar soalnya',
        security: [['bearerAuth' => []]],
        tags: ['Tryout (Exams)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function show($id)
    {
        $test = Test::with(['examCategory', 'questions.options'])->findOrFail($id);
        return response()->json($test, 200);
    }

    #[OA\Put(
        path: '/api/exams/{id}',
        operationId: 'updateExam',
        summary: 'Mengubah data Tryout',
        security: [['bearerAuth' => []]],
        tags: ['Tryout (Exams)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'title', type: 'string', example: 'Tryout SNBT Episode 1 (Update)'),
                new OA\Property(property: 'duration_minutes', type: 'integer', example: 150),
                new OA\Property(property: 'is_published', type: 'boolean', example: true)
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function update(Request $request, $id)
    {
        $test = Test::findOrFail($id);
        $test->update($request->all());
        return response()->json(['message' => 'Tryout berhasil diubah', 'exam' => $test], 200);
    }

    #[OA\Delete(
        path: '/api/exams/{id}',
        operationId: 'deleteExam',
        summary: 'Menghapus Tryout',
        security: [['bearerAuth' => []]],
        tags: ['Tryout (Exams)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function destroy($id)
    {
        Test::destroy($id);
        return response()->json(['message' => 'Tryout berhasil dihapus'], 200);
    }
}
