<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\RestockPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RestockPlanController extends Controller
{
    private const MAX_ACTIVE_PLANS = 5;
    private const SAFE_STOCK_THRESHOLD = 10;

    public function index(): JsonResponse
    {
        $plans = RestockPlan::with('product:id,sku,name,stock')
            ->latest()
            ->get();

        return response()->json(['data' => $plans]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer'],
            'target_qty' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $product = Product::find($validated['product_id']);
        if (!$product) {
            return response()->json([
                'message' => 'Produk tidak ditemukan.',
            ], 404);
        }

        if ($product->stock >= self::SAFE_STOCK_THRESHOLD) {
            return response()->json([
                'message' => 'Stok produk masih mencukupi (>= 10), belum perlu rencana restock.',
            ], 422);
        }

        if (RestockPlan::where('product_id', $product->id)->exists()) {
            return response()->json([
                'message' => 'Produk sudah ada di dalam daftar rencana restock.',
            ], 422);
        }

        if (RestockPlan::count() >= self::MAX_ACTIVE_PLANS) {
            return response()->json([
                'message' => 'Kapasitas rencana restock telah mencapai batas maksimal (5 item).',
            ], 422);
        }

        $plan = RestockPlan::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'target_qty' => $validated['target_qty'],
            'notes' => $validated['notes'] ?? null,
        ]);
        $plan->load('product:id,sku,name,stock');

        return response()->json([
            'message' => 'Rencana restock berhasil ditambahkan.',
            'data' => $plan,
        ], 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $plan = RestockPlan::find($id);
        if (!$plan) {
            return response()->json([
                'message' => 'Rencana restock tidak ditemukan.',
            ], 404);
        }

        $plan->delete();

        return response()->json([
            'message' => 'Rencana restock berhasil dihapus.',
        ], 200);
    }
}
