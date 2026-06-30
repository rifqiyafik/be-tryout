<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class QuestionDiscussionController extends Controller
{
    #[OA\Get(
        path: '/api/questions/{questionId}/discussions',
        operationId: 'getDiscussions',
        summary: 'Mendapatkan daftar diskusi/komentar pada sebuah soal',
        security: [['bearerAuth' => []]],
        tags: ['Fitur Siswa (Student Features)'],
        parameters: [
            new OA\Parameter(name: 'questionId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index($questionId)
    {
        $discussions = \App\Models\QuestionDiscussion::where('question_id', $questionId)
            ->whereNull('parent_id')
            ->with(['user:id,name', 'replies.user:id,name'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($discussions, 200);
    }

    #[OA\Post(
        path: '/api/questions/{questionId}/discussions',
        operationId: 'createDiscussion',
        summary: 'Menambahkan komentar/diskusi pada soal',
        security: [['bearerAuth' => []]],
        tags: ['Fitur Siswa (Student Features)'],
        parameters: [
            new OA\Parameter(name: 'questionId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['comment'],
            properties: [
                new OA\Property(property: 'comment', type: 'string', example: 'Bagian perhitungan x nya kurang paham kak')
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Komentar ditambahkan')]
    public function store(Request $request, $questionId)
    {
        $request->validate(['comment' => 'required|string']);
        $user = $request->user();

        $discussion = \App\Models\QuestionDiscussion::create([
            'question_id' => $questionId,
            'user_id' => $user->id,
            'comment_text' => $request->comment
        ]);

        return response()->json(['message' => 'Komentar ditambahkan', 'discussion' => $discussion->load('user:id,name')], 201);
    }

    #[OA\Delete(
        path: '/api/discussions/{id}',
        operationId: 'deleteDiscussion',
        summary: 'Menghapus komentar diskusi (Hanya untuk pemilik/admin)',
        security: [['bearerAuth' => []]],
        tags: ['Fitur Siswa (Student Features)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Komentar dihapus')]
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $discussion = \App\Models\QuestionDiscussion::where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $discussion->delete();
        return response()->json(['message' => 'Komentar dihapus'], 200);
    }
}
