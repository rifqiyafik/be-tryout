<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ProductController extends Controller
{
    #[OA\Get(
        path: '/api/products',
        operationId: 'getProducts',
        summary: 'Mendapatkan daftar Produk (Paket Ujian)',
        tags: ['E-Commerce (Products & Orders)'],
        parameters: [
            new OA\Parameter(name: 'search', in: 'query', required: false, schema: new OA\Schema(type: 'string'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function index(Request $request)
    {
        $query = \App\Models\Product::with('tests');

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->paginate(10), 200);
    }

    #[OA\Post(
        path: '/api/products',
        operationId: 'createProduct',
        summary: 'Membuat Produk Baru (Paket Ujian)',
        security: [['bearerAuth' => []]],
        tags: ['E-Commerce (Products & Orders)']
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'slug', 'price', 'duration_days'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Paket Intensif SNBT'),
                new OA\Property(property: 'slug', type: 'string', example: 'paket-intensif-snbt'),
                new OA\Property(property: 'description', type: 'string', example: 'Akses ke 10 Tryout Premium'),
                new OA\Property(property: 'price', type: 'number', format: 'float', example: 50000),
                new OA\Property(property: 'discount_price', type: 'number', format: 'float', nullable: true, example: 35000),
                new OA\Property(property: 'duration_days', type: 'integer', example: 30),
                new OA\Property(property: 'is_active', type: 'boolean', example: true),
                new OA\Property(property: 'tests', type: 'array', items: new OA\Items(type: 'integer', example: 1))
            ]
        )
    )]
    #[OA\Response(response: 201, description: 'Berhasil')]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string',
            'slug'           => 'required|string|unique:products,slug',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric',
            'discount_price' => 'nullable|numeric',
            'duration_days'  => 'required|integer',
            'is_active'      => 'boolean',
            'tests'          => 'array'
        ]);

        $product = \App\Models\Product::create($validated);

        if ($request->has('tests')) {
            $product->tests()->sync($request->tests);
        }

        return response()->json(['message' => 'Produk dibuat', 'product' => $product], 201);
    }

    #[OA\Get(
        path: '/api/products/{id}',
        operationId: 'getProductDetail',
        summary: 'Mendapatkan detail Produk',
        tags: ['E-Commerce (Products & Orders)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function show($id)
    {
        return response()->json(\App\Models\Product::with('tests')->findOrFail($id), 200);
    }

    #[OA\Put(
        path: '/api/products/{id}',
        operationId: 'updateProduct',
        summary: 'Mengubah Produk',
        security: [['bearerAuth' => []]],
        tags: ['E-Commerce (Products & Orders)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Paket Intensif SNBT (Update)'),
                new OA\Property(property: 'price', type: 'number', format: 'float', example: 45000),
                new OA\Property(property: 'discount_price', type: 'number', format: 'float', nullable: true, example: 30000),
                new OA\Property(property: 'duration_days', type: 'integer', example: 60)
            ]
        )
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function update(Request $request, $id)
    {
        $product = \App\Models\Product::findOrFail($id);
        
        $validated = $request->validate([
            'name'           => 'nullable|string',
            'slug'           => 'nullable|string|unique:products,slug,' . $product->id,
            'description'    => 'nullable|string',
            'price'          => 'nullable|numeric',
            'discount_price' => 'nullable|numeric',
            'duration_days'  => 'nullable|integer',
            'is_active'      => 'boolean',
            'tests'          => 'array'
        ]);
        
        $product->update($validated);

        if ($request->has('tests')) {
            $product->tests()->sync($request->tests);
        }

        return response()->json(['message' => 'Produk diubah', 'product' => $product], 200);
    }

    #[OA\Delete(
        path: '/api/products/{id}',
        operationId: 'deleteProduct',
        summary: 'Menghapus Produk',
        security: [['bearerAuth' => []]],
        tags: ['E-Commerce (Products & Orders)'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))
        ]
    )]
    #[OA\Response(response: 200, description: 'Berhasil')]
    public function destroy($id)
    {
        \App\Models\Product::destroy($id);
        return response()->json(['message' => 'Produk dihapus'], 200);
    }
}
