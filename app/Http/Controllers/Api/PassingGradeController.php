<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PassingGradeController extends Controller
{
    #[OA\Get(
        path: '/api/categories/{categoryId}/passing-grades',
        operationId: 'getPassingGrades',
        summary: 'Mendapatkan daftar Passing Grade untuk sebuah Kategori Paket',
        security: [['bearerAuth' => []]],
        tags: ['Passing Grade'],
        parameters: [
            new OA\Parameter(name: 'categoryId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Daftar passing grade')]
    public function index($categoryId)
    {
        $grades = \App\Models\PassingGrade::where('exam_category_id', $categoryId)->get();
        return response()->json($grades, 200);
    }

    #[OA\Post(
        path: '/api/categories/{categoryId}/passing-grades',
        operationId: 'createPassingGrade',
        summary: 'Membuat Passing Grade',
        security: [['bearerAuth' => []]],
        tags: ['Passing Grade'],
        parameters: [
            new OA\Parameter(name: 'categoryId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['score_minimum', 'year'],
            properties: [
                new OA\Property(property: 'score_minimum', type: 'integer', example: 500),
                new OA\Property(property: 'year', type: 'integer', example: 2026),
                new OA\Property(property: 'description', type: 'string', example: 'Passing grade untuk jalur SNBT')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Berhasil')]
    public function store(Request $request, $categoryId)
    {
        $validated = $request->validate([
            'score_minimum' => 'required|integer',
            'year' => 'required|integer',
            'description' => 'nullable|string'
        ]);

        $validated['exam_category_id'] = $categoryId;
        $grade = \App\Models\PassingGrade::create($validated);

        return response()->json(['message' => 'Passing grade dibuat', 'passing_grade' => $grade], 201);
    }

    #[OA\Put(
        path: '/api/passing-grades/{id}',
        operationId: 'updatePassingGrade',
        summary: 'Mengubah Passing Grade',
        security: [['bearerAuth' => []]],
        tags: ['Passing Grade'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Lulus PTN (Update)'),
                new OA\Property(property: 'score_minimum', type: 'integer', example: 550)
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function update(Request $request, $id)
    {
        $grade = \App\Models\PassingGrade::findOrFail($id);
        $grade->update($request->all());

        return response()->json(['message' => 'Passing grade diubah', 'passing_grade' => $grade], 200);
    }

    #[OA\Delete(
        path: '/api/passing-grades/{id}',
        operationId: 'deletePassingGrade',
        summary: 'Menghapus Passing Grade',
        security: [['bearerAuth' => []]],
        tags: ['Passing Grade'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil dihapus')]
    public function destroy($id)
    {
        \App\Models\PassingGrade::destroy($id);
        return response()->json(['message' => 'Passing grade dihapus'], 200);
    }
}
