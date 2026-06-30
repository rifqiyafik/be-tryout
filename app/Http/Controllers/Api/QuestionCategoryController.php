<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class QuestionCategoryController extends Controller
{
    #[OA\Get(
        path: '/api/question-categories',
        operationId: 'getQuestionCategoriesList',
        summary: 'Mendapatkan daftar Kategori Soal (Sub-Test)',
        security: [['bearerAuth' => []]],
        tags: ['Kategori Soal (Question Category)'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', default: 10))
        ]
    )]
    #[OA\Response(response: 200, description: 'Daftar kategori soal berhasil diambil')]
    public function index(Request $request)
    {
        $query = \App\Models\QuestionCategory::query();

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $perPage = $request->input('per_page', 10);
        return response()->json($query->paginate($perPage), 200);
    }

    #[OA\Post(
        path: '/api/question-categories',
        operationId: 'createQuestionCategory',
        summary: 'Membuat Kategori Soal Baru',
        security: [['bearerAuth' => []]],
        tags: ['Kategori Soal (Question Category)']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['exam_category_id', 'name', 'slug'],
            properties: [
                new OA\Property(property: 'exam_category_id', type: 'integer', example: 1),
                new OA\Property(property: 'name', type: 'string', example: 'Penalaran Umum'),
                new OA\Property(property: 'slug', type: 'string', example: 'penalaran-umum'),
                new OA\Property(property: 'description', type: 'string', example: 'Soal logika dan penalaran')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Kategori soal berhasil dibuat')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_category_id' => 'required|exists:exam_categories,id',
            'name' => 'required|string',
            'slug' => 'required|string',
            'description' => 'nullable|string'
        ]);

        $category = \App\Models\QuestionCategory::create($validated);
        return response()->json(['message' => 'Kategori soal berhasil dibuat', 'category' => $category], 201);
    }

    #[OA\Get(
        path: '/api/question-categories/{id}',
        operationId: 'getQuestionCategoryDetail',
        summary: 'Mendapatkan detail Kategori Soal',
        security: [['bearerAuth' => []]],
        tags: ['Kategori Soal (Question Category)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Detail kategori soal berhasil diambil')]
    public function show($id)
    {
        return response()->json(\App\Models\QuestionCategory::findOrFail($id), 200);
    }

    #[OA\Put(
        path: '/api/question-categories/{id}',
        operationId: 'updateQuestionCategory',
        summary: 'Mengubah Kategori Soal',
        security: [['bearerAuth' => []]],
        tags: ['Kategori Soal (Question Category)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Penalaran Umum (Update)'),
                new OA\Property(property: 'description', type: 'string', example: 'Deskripsi update')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Kategori soal berhasil diubah')]
    public function update(Request $request, $id)
    {
        $category = \App\Models\QuestionCategory::findOrFail($id);
        $category->update($request->all());

        return response()->json(['message' => 'Kategori soal berhasil diubah', 'category' => $category], 200);
    }

    #[OA\Delete(
        path: '/api/question-categories/{id}',
        operationId: 'deleteQuestionCategory',
        summary: 'Menghapus Kategori Soal',
        security: [['bearerAuth' => []]],
        tags: ['Kategori Soal (Question Category)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Kategori soal berhasil dihapus')]
    public function destroy($id)
    {
        \App\Models\QuestionCategory::destroy($id);
        return response()->json(['message' => 'Kategori soal berhasil dihapus'], 200);
    }
}
