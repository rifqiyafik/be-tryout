<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class OrderController extends Controller
{
    #[OA\Get(
        path: '/api/orders',
        operationId: 'getOrders',
        summary: 'Mendapatkan riwayat Transaksi (Order) User',
        security: [['bearerAuth' => []]],
        tags: ['E-Commerce (Products & Orders)']
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = \App\Models\Order::where('user_id', $user->id)
            ->with(['product', 'coupon'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json($orders, 200);
    }

    #[OA\Post(
        path: '/api/orders',
        operationId: 'createOrder',
        summary: 'Membuat Transaksi / Checkout',
        security: [['bearerAuth' => []]],
        tags: ['E-Commerce (Products & Orders)']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['product_id'],
            properties: [
                new OA\Property(property: 'product_id', type: 'integer', example: 1),
                new OA\Property(property: 'coupon_code', type: 'string', example: 'PROMO2026', nullable: true)
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Transaksi berhasil dibuat')]
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'coupon_code' => 'nullable|string'
        ]);

        $user = $request->user();
        $product = \App\Models\Product::findOrFail($request->product_id);
        
        $originalPrice = $product->discount_price ?? $product->price;
        $couponId = null;

        if ($request->coupon_code) {
            $coupon = \App\Models\Coupon::where('code', $request->coupon_code)
                ->where('is_active', true)
                ->first();

            if ($coupon) {
                $couponId = $coupon->id;
                if ($coupon->type === 'percent') {
                    $originalPrice = $originalPrice - ($originalPrice * ($coupon->value / 100));
                } else {
                    $originalPrice = max(0, $originalPrice - $coupon->value);
                }
            }
        }

        $order = \App\Models\Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'coupon_id' => $couponId,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'amount' => $originalPrice,
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Transaksi berhasil dibuat', 'order' => $order->load(['product', 'coupon'])], 201);
    }

    #[OA\Get(
        path: '/api/orders/{id}',
        operationId: 'getOrderDetail',
        summary: 'Mendapatkan detail Transaksi',
        security: [['bearerAuth' => []]],
        tags: ['E-Commerce (Products & Orders)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function show(Request $request, $id)
    {
        $user = $request->user();
        $order = \App\Models\Order::with(['product', 'coupon'])
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        return response()->json($order, 200);
    }
}
