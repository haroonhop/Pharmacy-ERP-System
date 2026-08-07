<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'medicine'])->orderBy('purchase_date', 'desc')->get();
        return view('purchases.index', compact('purchases'));
    }
    
    public function create()
    {
        $suppliers = Supplier::all();
        $medicines = Medicine::all();
        return view('purchases.create', compact('suppliers', 'medicines'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,supplier_id',
            'medicine_id' => 'required|exists:medicines,medicine_id',
            'quantity' => 'required|integer|min:1',
            'purchase_date' => 'required|date'
        ]);
        
        DB::transaction(function () use ($request) {
            $purchase = Purchase::create($request->all());
            
            // Update stock
            $medicine = Medicine::findOrFail($request->medicine_id);
            $medicine->stock_quantity += $request->quantity;
            $medicine->save();

            // Log stock movement
            StockMovement::create([
                'medicine_id' => $medicine->medicine_id,
                'type' => 'in',
                'quantity' => $request->quantity,
                'reference' => 'PO-' . $purchase->purchase_id,
                'notes' => 'Purchase recorded',
                'user_id' => Session::get('user_id'),
            ]);
        });
        
        return redirect()->route('purchases.index')->with('success', 'Purchase recorded successfully');
    }
    
    public function destroy($id)
    {
        $purchase = Purchase::findOrFail($id);
        $purchase->delete();
        return redirect()->route('purchases.index')->with('success', 'Purchase deleted successfully');
    }
}