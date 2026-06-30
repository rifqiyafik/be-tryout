<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class UserStreakController extends Controller
{
    #[OA\Get(
        path: '/api/streaks',
        operationId: 'getUserStreak',
        summary: 'Mendapatkan rekor belajar harian (Streak) user',
        security: [['bearerAuth' => []]],
        tags: ['Fitur Siswa (Student Features)']
    )]
    #[OA\Response(response: 200, description: 'Data streak user')]
    public function index(Request $request)
    {
        $user = $request->user();
        
        // Catat aktivitas hari ini jika belum ada
        \App\Models\UserStreak::firstOrCreate([
            'user_id' => $user->id,
            'activity_date' => now()->toDateString()
        ]);

        // Hitung streak (hari beruntun yang aktif)
        $streaks = \App\Models\UserStreak::where('user_id', $user->id)
            ->orderBy('activity_date', 'desc')
            ->get();

        $currentStreak = 0;
        $checkDate = now()->toDateString();

        foreach ($streaks as $streak) {
            if ($streak->activity_date === $checkDate) {
                $currentStreak++;
                $checkDate = now()->subDays($currentStreak)->toDateString();
            } else {
                break;
            }
        }

        return response()->json([
            'current_streak' => $currentStreak,
            'total_active_days' => $streaks->count(),
            'history' => $streaks->take(30) // 30 hari terakhir
        ], 200);
    }
}
