<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMedicines = Medicine::count();
        $totalSuppliers = Supplier::count();
        $totalCustomers = Customer::count();
        $totalPurchases = Purchase::count();

        $todaySales = Sale::whereDate('sale_date', today())->sum('total_price');
        $totalRevenue = Sale::sum('total_price');
        
        $lowStockMedicines = Medicine::with('supplier')
            ->whereColumn('stock_quantity', '<=', 'reorder_level')
            ->get();
            
        $expiringMedicines = Medicine::with('supplier')
            ->whereBetween('expiry_date', [now(), now()->addDays(30)])
            ->get();

        $expiredMedicinesCount = Medicine::where('expiry_date', '<', now())->count();

        $recentSales = Sale::with(['medicine', 'customer'])->orderBy('sale_date', 'desc')->take(5)->get();
        $recentPurchases = Purchase::with(['supplier', 'medicine'])->orderBy('purchase_date', 'desc')->take(5)->get();

        // Chart 1: Last 7 Days Sales Trend
        $chartDates = collect();
        $chartSales = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayName = now()->subDays($i)->format('M d');
            $salesVal = Sale::whereDate('sale_date', $date)->sum('total_price');
            $chartDates->push($dayName);
            $chartSales->push((float)$salesVal);
        }

        // Chart 2: Category Breakdown
        $categoriesData = Category::withCount('medicines')->get();
        $categoryLabels = $categoriesData->pluck('name');
        $categoryCounts = $categoriesData->pluck('medicines_count');

        // Chart 3: Monthly Sales vs Purchases (Last 6 Months)
        $monthsLabels = collect();
        $monthlySalesData = collect();
        $monthlyPurchasesData = collect();
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthsLabels->push($date->format('M Y'));
            
            $mSales = Sale::whereYear('sale_date', $date->year)
                ->whereMonth('sale_date', $date->month)
                ->sum('total_price');
                
            $mPurchases = Purchase::whereYear('purchase_date', $date->year)
                ->whereMonth('purchase_date', $date->month)
                ->count(); // or total spent

            $monthlySalesData->push((float)$mSales);
            $monthlyPurchasesData->push((int)$mPurchases);
        }

        return view('dashboard', compact(
            'totalMedicines',
            'totalSuppliers',
            'totalCustomers',
            'totalPurchases',
            'todaySales',
            'totalRevenue',
            'lowStockMedicines',
            'expiringMedicines',
            'expiredMedicinesCount',
            'recentSales',
            'recentPurchases',
            'chartDates',
            'chartSales',
            'categoryLabels',
            'categoryCounts',
            'monthsLabels',
            'monthlySalesData',
            'monthlyPurchasesData'
        ));
    }
}
