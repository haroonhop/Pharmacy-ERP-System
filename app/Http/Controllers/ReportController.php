<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $medicines = Medicine::all();
        $stats = [
            'total_medicines' => $medicines->count(),
            'low_stock' => $medicines->filter(fn($m) => $m->isLowStock())->count(),
            'expired' => $medicines->filter(fn($m) => $m->isExpired())->count(),
            'today_sales' => Sale::whereDate('sale_date', today())->sum('total_price'),
            'month_sales' => Sale::whereMonth('sale_date', now()->month)->whereYear('sale_date', now()->year)->sum('total_price'),
            'month_purchases' => Purchase::whereMonth('purchase_date', now()->month)->whereYear('purchase_date', now()->year)->count(),
        ];

        return view('reports.index', compact('stats'));
    }
    
    public function salesReport(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->format('Y-m-d');
        $endDate = $request->end_date ?? now()->endOfMonth()->format('Y-m-d');
        
        $sales = Sale::with(['medicine', 'customer'])
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->orderBy('sale_date', 'desc')
            ->get();
            
        $totalSales = $sales->sum('total_price');
        $totalItems = $sales->sum('quantity');
        
        return view('reports.sales', compact('sales', 'startDate', 'endDate', 'totalSales', 'totalItems'));
    }
    
    public function stockReport()
    {
        $medicines = Medicine::with(['supplier', 'category'])->get();
        $totalItems = $medicines->sum('stock_quantity');
        $lowStock = $medicines->filter(fn($m) => $m->isLowStock());
        $expired = $medicines->filter(fn($m) => $m->isExpired());
        
        return view('reports.stock', compact('medicines', 'totalItems', 'lowStock', 'expired'));
    }
    
    public function expiredReport()
    {
        $expiredMedicines = Medicine::with('supplier')
            ->where('expiry_date', '<', now())
            ->get();
            
        $expiringSoon = Medicine::with('supplier')
            ->whereBetween('expiry_date', [now(), now()->addDays(30)])
            ->get();
            
        return view('reports.expired', compact('expiredMedicines', 'expiringSoon'));
    }
}