<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExamCategory;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ExamCategoryController extends Controller
{
    #[OA\Get(
        path: '/api/categories',
        operationId: 'getCategoriesList',
        summary: 'Mendapatkan daftar Kategori Ujian',
        security: [['bearerAuth' => []]],
        tags: ['Kategori Ujian'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', required: false, description: 'Cari berdasarkan nama', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'page', in: 'query', required: false, description: 'Halaman pagination', schema: new OA\Schema(type: 'integer', default: 1)),
            new OA\Parameter(name: 'per_page', in: 'query', required: false, description: 'Jumlah item per halaman', schema: new OA\Schema(type: 'integer', default: 10))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $query = ExamCategory::query();

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $perPage = $request->input('per_page', 10);
        $categories = $query->paginate($perPage);

        return response()->json($categories, 200);
    }

    #[OA\Post(
        path: '/api/categories',
        operationId: 'createCategory',
        summary: 'Membuat Kategori Ujian Baru',
        security: [['bearerAuth' => []]],
        tags: ['Kategori Ujian']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'slug'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'SNBT 2026'),
                new OA\Property(property: 'slug', type: 'string', example: 'snbt-2026'),
                new OA\Property(property: 'description', type: 'string', example: 'Kumpulan Tryout SNBT 2026')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Berhasil')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'slug' => 'required|string|unique:exam_categories,slug',
            'description' => 'nullable|string',
        ]);

        $category = \App\Models\ExamCategory::create($validated);
        return response()->json(['message' => 'Kategori ujian dibuat', 'category' => $category], 201);
    }

    #[OA\Get(
        path: '/api/categories/{id}',
        operationId: 'getCategoryDetail',
        summary: 'Mendapatkan detail Kategori Ujian',
        security: [['bearerAuth' => []]],
        tags: ['Kategori Ujian'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function show($id)
    {
        return response()->json(ExamCategory::findOrFail($id), 200);
    }

    #[OA\Put(
        path: '/api/categories/{id}',
        operationId: 'updateCategory',
        summary: 'Mengubah data Kategori Ujian',
        security: [['bearerAuth' => []]],
        tags: ['Kategori Ujian'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'SNBT 2026 Revisi'),
                new OA\Property(property: 'slug', type: 'string', example: 'snbt-2026-revisi'),
                new OA\Property(property: 'description', type: 'string', example: 'Deskripsi yang direvisi')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function update(Request $request, $id)
    {
        $category = \App\Models\ExamCategory::findOrFail($id);
        $category->update($request->all());
        return response()->json(['message' => 'Kategori ujian diubah', 'category' => $category], 200);
    }

    #[OA\Delete(
        path: '/api/categories/{id}',
        operationId: 'deleteCategory',
        summary: 'Menghapus Kategori Ujian',
        security: [['bearerAuth' => []]],
        tags: ['Kategori Ujian'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function destroy($id)
    {
        \App\Models\ExamCategory::destroy($id);
        return response()->json(['message' => 'Kategori ujian dihapus'], 200);
    }
}
