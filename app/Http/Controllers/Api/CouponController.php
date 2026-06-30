<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Carbon\Carbon;

class CouponController extends Controller
{
    #[OA\Get(
        path: '/api/coupons',
        operationId: 'getCoupons',
        summary: 'Mendapatkan daftar Kupon Diskon',
        security: [['bearerAuth' => []]],
        tags: ['E-Commerce (Products & Orders)']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index()
    {
        return response()->json(\App\Models\Coupon::all(), 200);
    }

    #[OA\Post(
        path: '/api/coupons',
        operationId: 'createCoupon',
        summary: 'Membuat Kupon Baru',
        security: [['bearerAuth' => []]],
        tags: ['E-Commerce (Products & Orders)']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['code', 'type', 'value'],
            properties: [
                new OA\Property(property: 'code', type: 'string', example: 'PROMO2026'),
                new OA\Property(property: 'type', type: 'string', example: 'percent', description: 'percent atau fixed'),
                new OA\Property(property: 'value', type: 'number', format: 'float', example: 10),
                new OA\Property(property: 'valid_from', type: 'string', format: 'date-time', nullable: true, example: '2026-06-01 00:00:00'),
                new OA\Property(property: 'valid_until', type: 'string', format: 'date-time', nullable: true, example: '2026-12-31 23:59:59'),
                new OA\Property(property: 'is_active', type: 'boolean', example: true)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Berhasil')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => 'required|string|unique:coupons,code',
            'type'        => 'required|in:percent,fixed',
            'value'       => 'required|numeric',
            'valid_from'  => 'nullable|date',
            'valid_until' => 'nullable|date',
            'is_active'   => 'boolean'
        ]);

        $coupon = \App\Models\Coupon::create($validated);
        return response()->json(['message' => 'Kupon dibuat', 'coupon' => $coupon], 201);
    }

    #[OA\Post(
        path: '/api/coupons/validate',
        operationId: 'validateCoupon',
        summary: 'Memvalidasi Kupon Diskon',
        security: [['bearerAuth' => []]],
        tags: ['E-Commerce (Products & Orders)']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['code'],
            properties: [
                new OA\Property(property: 'code', type: 'string', example: 'PROMO2026')
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Kupon valid')]
    public function validateCoupon(Request $request)
    {
        $code = $request->input('code');
        $coupon = \App\Models\Coupon::where('code', $code)->first();

        if (!$coupon) {
            return response()->json(['message' => 'Kupon tidak ditemukan'], 404);
        }
        
        if (!$coupon->is_active) {
            return response()->json(['message' => 'Kupon sudah tidak aktif'], 400);
        }

        $now = Carbon::now();

        if ($coupon->valid_from && $now->lt($coupon->valid_from)) {
            return response()->json(['message' => 'Kupon belum dapat digunakan'], 400);
        }

        if ($coupon->valid_until && $now->gt($coupon->valid_until)) {
            return response()->json(['message' => 'Kupon sudah kedaluwarsa'], 400);
        }

        return response()->json(['message' => 'Kupon valid', 'coupon' => $coupon], 200);
    }

    #[OA\Delete(
        path: '/api/coupons/{id}',
        operationId: 'deleteCoupon',
        summary: 'Menghapus Kupon',
        security: [['bearerAuth' => []]],
        tags: ['E-Commerce (Products & Orders)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function destroy($id)
    {
        \App\Models\Coupon::destroy($id);
        return response()->json(['message' => 'Kupon dihapus'], 200);
    }
}
