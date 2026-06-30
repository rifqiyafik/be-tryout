<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class QuestionReportController extends Controller
{
    #[OA\Get(
        path: '/api/question-reports',
        operationId: 'getQuestionReports',
        summary: 'Mendapatkan daftar laporan soal',
        security: [['bearerAuth' => []]],
        tags: ['Fitur Siswa (Student Features)']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $reports = \App\Models\QuestionReport::with(['question:id,question_text', 'user:id,name'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($reports, 200);
    }

    #[OA\Post(
        path: '/api/questions/{questionId}/reports',
        operationId: 'createQuestionReport',
        summary: 'Melaporkan soal yang bermasalah (salah kunci, error, dsb)',
        security: [['bearerAuth' => []]],
        tags: ['Fitur Siswa (Student Features)'],
        parameters: [
            new OA\Parameter(name: 'questionId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['type', 'message'],
            properties: [
                new OA\Property(property: 'type', type: 'string', example: 'Salah Kunci Jawaban'),
                new OA\Property(property: 'message', type: 'string', example: 'Jawaban yang benar harusnya A karena...')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Laporan berhasil dikirim')]
    public function store(Request $request, $questionId)
    {
        $request->validate([
            'type' => 'required|string',
            'message' => 'required|string'
        ]);

        $user = $request->user();
        $report = \App\Models\QuestionReport::create([
            'question_id' => $questionId,
            'user_id' => $user->id,
            'type' => $request->type,
            'message' => $request->message,
            'status' => 'pending'
        ]);

        return response()->json(['message' => 'Laporan berhasil dikirim', 'report' => $report], 201);
    }
}
