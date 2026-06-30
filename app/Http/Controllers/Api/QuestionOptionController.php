<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class QuestionOptionController extends Controller
{
    #[OA\Get(
        path: '/api/questions/{questionId}/options',
        operationId: 'getOptionsList',
        summary: 'Mendapatkan daftar Opsi Jawaban dari sebuah Soal',
        security: [['bearerAuth' => []]],
        tags: ['Opsi Jawaban (Options)'],
        parameters: [
            new OA\Parameter(name: 'questionId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Daftar opsi berhasil diambil')]
    public function index($questionId)
    {
        $options = \App\Models\QuestionOption::where('question_id', $questionId)->get();
        return response()->json($options, 200);
    }

    #[OA\Post(
        path: '/api/questions/{questionId}/options',
        operationId: 'createOption',
        summary: 'Membuat Opsi Jawaban Baru (A, B, C, D, E)',
        security: [['bearerAuth' => []]],
        tags: ['Opsi Jawaban (Options)'],
        parameters: [
            new OA\Parameter(name: 'questionId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['option_label', 'option_text', 'is_correct'],
            properties: [
                new OA\Property(property: 'option_label', type: 'string', example: 'A'),
                new OA\Property(property: 'option_text', type: 'string', example: 'Hasil dari 2+2 adalah 4'),
                new OA\Property(property: 'option_image', type: 'string', nullable: true, example: null),
                new OA\Property(property: 'is_correct', type: 'boolean', example: true),
                new OA\Property(property: 'score_value', type: 'integer', example: 5)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Opsi berhasil dibuat')]
    public function store(Request $request, $questionId)
    {
        $validated = $request->validate([
            'option_label' => 'required|string|max:5',
            'option_text'  => 'required|string',
            'option_image' => 'nullable|string',
            'is_correct'   => 'required|boolean',
            'score_value'  => 'nullable|integer',
        ]);

        $validated['question_id'] = $questionId;
        $option = \App\Models\QuestionOption::create($validated);

        return response()->json(['message' => 'Opsi berhasil dibuat', 'option' => $option], 201);
    }

    #[OA\Get(
        path: '/api/options/{id}',
        operationId: 'getOptionDetail',
        summary: 'Mendapatkan detail satu Opsi Jawaban',
        security: [['bearerAuth' => []]],
        tags: ['Opsi Jawaban (Options)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Detail opsi berhasil diambil')]
    public function show($id)
    {
        $option = \App\Models\QuestionOption::findOrFail($id);
        return response()->json($option, 200);
    }

    #[OA\Put(
        path: '/api/options/{id}',
        operationId: 'updateOption',
        summary: 'Mengubah Opsi Jawaban',
        security: [['bearerAuth' => []]],
        tags: ['Opsi Jawaban (Options)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'option_label', type: 'string', example: 'B'),
                new OA\Property(property: 'option_text', type: 'string', example: 'Jawaban yang direvisi'),
                new OA\Property(property: 'is_correct', type: 'boolean', example: false),
                new OA\Property(property: 'score_value', type: 'integer', example: 0)
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Opsi berhasil diubah')]
    public function update(Request $request, $id)
    {
        $option = \App\Models\QuestionOption::findOrFail($id);
        $option->update($request->all());
        return response()->json(['message' => 'Opsi berhasil diubah', 'option' => $option], 200);
    }

    #[OA\Delete(
        path: '/api/options/{id}',
        operationId: 'deleteOption',
        summary: 'Menghapus Opsi Jawaban',
        security: [['bearerAuth' => []]],
        tags: ['Opsi Jawaban (Options)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Opsi berhasil dihapus')]
    public function destroy($id)
    {
        \App\Models\QuestionOption::destroy($id);
        return response()->json(['message' => 'Opsi berhasil dihapus'], 200);
    }
}
