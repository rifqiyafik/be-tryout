<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class UserAccessController extends Controller
{
    #[OA\Get(
        path: '/api/user/accesses',
        operationId: 'getUserAccesses',
        summary: 'Mendapatkan daftar akses Tryout yang dimiliki User',
        security: [['bearerAuth' => []]],
        tags: ['E-Commerce (Products & Orders)']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $user = $request->user();
        $now = now();

        $accesses = \App\Models\UserAccess::where('user_id', $user->id)
            ->where('is_active', true)
            ->where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->with('product.tests')
            ->get();

        return response()->json($accesses, 200);
    }
}
