<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->with('category')
            ->latest()
            ->paginate(12);

        return view('pelanggan.dashboard', [
            'products' => $products,
            'role' => 'pelanggan'
        ]);
    }
}
