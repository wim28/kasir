<?php

namespace App\Http\Controllers;

use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // Total semua produk
        $totalProducts = Product::count();

        // Produk yang stoknya sudah mencapai batas minimum
        $lowStockProducts = Product::whereColumn(
            'stock',
            '<=',
            'minimum_stock'
        )->count();

        return view('dashboard', compact(
            'totalProducts',
            'lowStockProducts'
        ));
    }
}