<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BookmarkedQuestionController extends Controller
{
    #[OA\Get(
        path: '/api/bookmarks',
        operationId: 'getBookmarks',
        summary: 'Mendapatkan daftar soal yang disimpan (Bookmark)',
        security: [['bearerAuth' => []]],
        tags: ['Fitur Siswa (Student Features)']
    )]
    #[OA\Response(response: 200, description: 'Berhasil mendapatkan daftar bookmark')]
    public function index(Request $request)
    {
        $user = $request->user();
        $bookmarks = \App\Models\BookmarkedQuestion::where('user_id', $user->id)
            ->with('question.options')
            ->get();

        return response()->json($bookmarks, 200);
    }

    #[OA\Post(
        path: '/api/bookmarks',
        operationId: 'addBookmark',
        summary: 'Menyimpan soal ke Bookmark',
        security: [['bearerAuth' => []]],
        tags: ['Fitur Siswa (Student Features)']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['question_id'],
            properties: [
                new OA\Property(property: 'question_id', type: 'integer', example: 1)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Soal berhasil dibookmark')]
    public function store(Request $request)
    {
        $request->validate(['question_id' => 'required|exists:questions,id']);
        $user = $request->user();

        $bookmark = \App\Models\BookmarkedQuestion::firstOrCreate([
            'user_id' => $user->id,
            'question_id' => $request->question_id
        ]);

        return response()->json(['message' => 'Soal dibookmark', 'bookmark' => $bookmark], 201);
    }

    #[OA\Delete(
        path: '/api/bookmarks/{questionId}',
        operationId: 'removeBookmark',
        summary: 'Menghapus soal dari Bookmark',
        security: [['bearerAuth' => []]],
        tags: ['Fitur Siswa (Student Features)'],
        parameters: [
            new OA\Parameter(name: 'questionId', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Soal dihapus dari bookmark')]
    public function destroy(Request $request, $questionId)
    {
        $user = $request->user();
        \App\Models\BookmarkedQuestion::where('user_id', $user->id)
            ->where('question_id', $questionId)
            ->delete();

        return response()->json(['message' => 'Soal dihapus dari bookmark'], 200);
    }
}
