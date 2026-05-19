<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'stats' => [
                'users' => User::query()->count(),
                'categories' => Category::query()->count(),
                'products' => Product::query()->count(),
                'transactions' => Transaction::query()->count(),
                'revenue' => Transaction::query()->where('status', 'sudah')->sum('total_price'),
            ],
            'lowStockProducts' => Product::query()
                ->with('category')
                ->orderBy('stock')
                ->limit(5)
                ->get(),
            'recentTransactions' => Transaction::query()
                ->with(['user', 'details.product'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
