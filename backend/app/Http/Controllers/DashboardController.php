<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $today = now()->toDateString();
        $todayRevenue = Sale::where('user_id', $user->id)
            ->whereDate('created_at', $today)
            ->sum('total');

        $totalTransactions = Sale::where('user_id', $user->id)->count();

        $topProducts = SaleItem::selectRaw('product_id, SUM(quantity) as total_sold')
            ->join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->where('sales.user_id', $user->id)
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->with('product')
            ->get()
            ->map(function ($item) {
                return [
                    'product' => $item->product,
                    'total_sold' => $item->total_sold,
                ];
            });

        $recentSales = Sale::where('user_id', $user->id)
            ->with('saleItems.product')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'today_revenue' => $todayRevenue,
            'total_transactions' => $totalTransactions,
            'top_products' => $topProducts,
            'recent_sales' => $recentSales,
        ]);
    }
}
