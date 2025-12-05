<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $sales = Sale::where('user_id', $user->id)
            ->with('saleItems.product')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return response()->json($sales);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $user = $request->user();
        $total = 0;
        $saleItems = [];

        DB::transaction(function () use ($request, $user, &$total, &$saleItems) {
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}");
                }
                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;
                $saleItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ];
                $product->decrement('stock', $item['quantity']);
            }

            $sale = Sale::create([
                'user_id' => $user->id,
                'total' => $total,
            ]);

            foreach ($saleItems as &$item) {
                $item['sale_id'] = $sale->id;
            }

            SaleItem::insert($saleItems);
        });

        return response()->json(['message' => 'Sale created successfully', 'total' => $total], 201);
    }
}
