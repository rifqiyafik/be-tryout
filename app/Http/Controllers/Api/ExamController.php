<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExamCategory;
use App\Models\Test;
use App\Models\Question;
use App\Models\BookmarkedQuestion;
use App\Models\QuestionDiscussion;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function categories()
    {
        return response()->json(ExamCategory::with('passingGrades')->get(), 200);
    }

    public function tests(Request $request)
    {
        $query = Test::where('is_published', true);

        if ($request->has('category')) {
            $query->whereHas('examCategory', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        return response()->json($query->with('examCategory')->get(), 200);
    }

    public function showTest(Request $request, $id)
    {
        $test = Test::with(['examCategory', 'questions.options' => function($query) {
            // Sembunyikan field is_correct saat ujian sedang dimuat
            $query->select('id', 'question_id', 'option_label', 'option_text', 'option_image');
        }])->findOrFail($id);

        return response()->json($test, 200);
    }

    // ──────────────────────────────
    // 🏷️ FITUR BOOKMARK SOAL
    // ──────────────────────────────
    public function toggleBookmark(Request $request, $questionId)
    {
        $user = $request->user();
        Question::findOrFail($questionId);

        $bookmark = BookmarkedQuestion::where('user_id', $user->id)
                                      ->where('question_id', $questionId)
                                      ->first();

        if ($bookmark) {
            $bookmark->delete();
            return response()->json(['message' => 'Bookmark dihapus', 'bookmarked' => false], 200);
        } else {
            BookmarkedQuestion::create([
                'user_id' => $user->id,
                'question_id' => $questionId
            ]);
            return response()->json(['message' => 'Bookmark disimpan', 'bookmarked' => true], 201);
        }
    }

    // ──────────────────────────────
    // 💬 FITUR DISKUSI SOAL
    // ──────────────────────────────
    public function getDiscussions($questionId)
    {
        $discussions = QuestionDiscussion::with('user:id,name,avatar')
                                         ->where('question_id', $questionId)
                                         ->whereNull('parent_id')
                                         ->with('replies.user:id,name,avatar')
                                         ->orderBy('created_at', 'desc')
                                         ->get();

        return response()->json($discussions, 200);
    }

    public function postComment(Request $request, $questionId)
    {
        $request->validate([
            'comment_text' => 'required|string',
            'parent_id' => 'nullable|exists:question_discussions,id'
        ]);

        $comment = QuestionDiscussion::create([
            'question_id' => $questionId,
            'user_id' => $request->user()->id,
            'parent_id' => $request->parent_id,
            'comment_text' => $request->comment_text
        ]);

        return response()->json($comment->load('user:id,name,avatar'), 201);
    }
}
