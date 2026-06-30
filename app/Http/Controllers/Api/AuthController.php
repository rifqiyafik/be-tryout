<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use OpenApi\Attributes as OA;
use App\Models\User;
use App\Models\UserStreak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    #[OA\Post(
        path: '/api/register',
        operationId: 'userRegister',
        summary: 'Mendaftarkan Pengguna Baru',
        tags: ['Autentikasi']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'email', 'password'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Budi Santoso'),
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'budi@example.com'),
                new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password123')
            ]
        )
    )]
    #[OA\Response(
        response: 201,
        description: 'Pendaftaran Berhasil',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'user', type: 'object'),
                new OA\Property(property: 'access_token', type: 'string')
            ]
        )
    )]
    public function register(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email|unique:users,email',
            'password' => 'required|string|min:6'
        ]);

        $user = User::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'password' => bcrypt($fields['password']),
            'role' => 'user',
            'subscription_status' => 'free',
            'streak_count' => 1,
            'last_active_at' => now()
        ]);

        UserStreak::firstOrCreate([
            'user_id' => $user->id,
            'activity_date' => now()->toDateString()
        ]);

        $token = Auth::guard('api')->login($user);

        return $this->respondWithToken($token, $user, 201);
    }

    #[OA\Post(
        path: '/api/login',
        operationId: 'userLogin',
        summary: 'Masuk Pengguna (Login)',
        tags: ['Autentikasi']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['email', 'password'],
            properties: [
                new OA\Property(property: 'email', type: 'string', format: 'email', example: 'user@oxerity.com'),
                new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password123')
            ]
        )
    )]
    #[OA\Response(
        response: 200,
        description: 'Login Sukses',
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'user', type: 'object'),
                new OA\Property(property: 'access_token', type: 'string'),
                new OA\Property(property: 'token_type', type: 'string', example: 'bearer')
            ]
        )
    )]
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string'
        ]);

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return response()->json(['message' => 'Email atau password salah.'], 401);
        }

        $user = Auth::guard('api')->user();

        // Streak check
        $today = now()->toDateString();
        $yesterday = now()->subDay()->toDateString();
        $activeYesterday = UserStreak::where('user_id', $user->id)->where('activity_date', $yesterday)->exists();
        $activeToday = UserStreak::where('user_id', $user->id)->where('activity_date', $today)->exists();

        if (!$activeToday) {
            UserStreak::create(['user_id' => $user->id, 'activity_date' => $today]);
            if ($activeYesterday) {
                $user->streak_count += 1;
            } else {
                $user->streak_count = 1;
            }
            $user->last_active_at = now();
            $user->save();
        }

        return $this->respondWithToken($token, $user, 200);
    }

    #[OA\Post(
        path: '/api/logout',
        operationId: 'userLogout',
        summary: 'Logout Pengguna',
        security: [['bearerAuth' => []]],
        tags: ['Autentikasi']
    )]
    #[OA\Response(response: 200, description: 'Logout Sukses')]
    public function logout()
    {
        Auth::guard('api')->logout();
        return response()->json(['message' => 'Berhasil logout.'], 200);
    }

    #[OA\Get(
        path: '/api/user',
        operationId: 'userProfile',
        summary: 'Ambil Profil Pengguna Aktif',
        security: [['bearerAuth' => []]],
        tags: ['Autentikasi']
    )]
    #[OA\Response(response: 200, description: 'Data Profil Pengguna')]
    public function profile()
    {
        return response()->json(Auth::guard('api')->user(), 200);
    }

    protected function respondWithToken($token, $user, $statusCode = 200)
    {
        return response()->json([
            'user' => $user,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => Auth::guard('api')->factory()->getTTL() * 60
        ], $statusCode);
    }
}
