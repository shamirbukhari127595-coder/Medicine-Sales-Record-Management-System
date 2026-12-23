<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $medicineCount = Medicine::count();

        $saleCount = Sale::count();

        $revenue = Sale::sum('total_amount');

        $recentSales = Sale::with('medicine')
            ->latest('sale_date')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'medicineCount',
            'saleCount',
            'revenue',
            'recentSales'
        ));
    }
}
