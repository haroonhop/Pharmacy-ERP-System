<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Supplier;
use App\Models\Category;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicine::with(['supplier', 'category']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('medicine_name', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhere('generic_name', 'like', "%{$search}%")
                  ->orWhere('batch_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'low_stock') {
                $query->whereColumn('stock_quantity', '<=', 'reorder_level');
            } elseif ($request->status === 'expired') {
                $query->where('expiry_date', '<', now());
            }
        }

        $medicines = $query->orderBy('medicine_name')->get();
        $categories = Category::all();

        return view('medicines.index', compact('medicines', 'categories'));
    }
    
    public function create()
    {
        $suppliers = Supplier::all();
        $categories = Category::all();
        return view('medicines.create', compact('suppliers', 'categories'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'medicine_name' => 'required',
            'price' => 'required|numeric|min:0',
            'expiry_date' => 'required|date',
            'stock_quantity' => 'required|integer|min:0',
            'supplier_id' => 'required|exists:suppliers,supplier_id',
            'barcode' => 'nullable|string|max:100',
            'generic_name' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:100',
            'purchase_price' => 'nullable|numeric|min:0',
            'reorder_level' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:categories,category_id',
            'location' => 'nullable|string|max:100'
        ]);
        
        Medicine::create($request->all());
        return redirect()->route('medicines.index')->with('success', 'Medicine added successfully');
    }
    
    public function show($id)
    {
        $medicine = Medicine::with(['supplier', 'category', 'sales', 'purchases', 'stockMovements'])->findOrFail($id);
        return view('medicines.show', compact('medicine'));
    }
    
    public function edit($id)
    {
        $medicine = Medicine::findOrFail($id);
        $suppliers = Supplier::all();
        $categories = Category::all();
        return view('medicines.edit', compact('medicine', 'suppliers', 'categories'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'medicine_name' => 'required',
            'price' => 'required|numeric|min:0',
            'expiry_date' => 'required|date',
            'stock_quantity' => 'required|integer|min:0',
            'supplier_id' => 'required|exists:suppliers,supplier_id',
            'barcode' => 'nullable|string|max:100',
            'generic_name' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:100',
            'purchase_price' => 'nullable|numeric|min:0',
            'reorder_level' => 'nullable|integer|min:0',
            'category_id' => 'nullable|exists:categories,category_id',
            'location' => 'nullable|string|max:100'
        ]);
        
        $medicine = Medicine::findOrFail($id);
        $medicine->update($request->all());
        return redirect()->route('medicines.index')->with('success', 'Medicine updated successfully');
    }
    
    public function destroy($id)
    {
        $medicine = Medicine::findOrFail($id);
        $medicine->delete();
        return redirect()->route('medicines.index')->with('success', 'Medicine deleted successfully');
    }
}