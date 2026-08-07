<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Sale;
use App\Models\Customer;
use App\Models\StockMovement;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['medicine', 'customer'])->orderBy('sale_date', 'desc')->get();
        return view('sales.index', compact('sales'));
    }
    
    public function create()
    {
        $medicines = Medicine::with('category')->where('stock_quantity', '>', 0)->get();
        $customers = Customer::all();
        $defaultTax = Setting::get('tax_rate', '5.0');
        return view('sales.create', compact('medicines', 'customers', 'defaultTax'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'medicine_id' => 'required|exists:medicines,medicine_id',
            'quantity' => 'required|integer|min:1',
            'sale_date' => 'required|date',
            'customer_id' => 'nullable|exists:customers,customer_id',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string'
        ]);
        
        try {
            $sale = DB::transaction(function () use ($request) {
                $medicine = Medicine::findOrFail($request->medicine_id);
                
                if ($medicine->stock_quantity < $request->quantity) {
                    throw new \Exception('Insufficient stock available. Current stock: ' . $medicine->stock_quantity);
                }
                
                $subtotal = $medicine->price * $request->quantity;
                $discount = $request->discount ?? 0;
                $tax = $request->tax ?? 0;
                $total_price = max(0, $subtotal - $discount + $tax);
                $invoice_number = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);
                
                $saleRecord = Sale::create([
                    'invoice_number' => $invoice_number,
                    'medicine_id' => $request->medicine_id,
                    'customer_id' => $request->customer_id,
                    'quantity' => $request->quantity,
                    'discount' => $discount,
                    'tax' => $tax,
                    'total_price' => $total_price,
                    'payment_method' => $request->payment_method ?? 'Cash',
                    'sale_date' => $request->sale_date
                ]);
                
                // Update stock
                $medicine->stock_quantity -= $request->quantity;
                $medicine->save();

                // Log stock movement
                StockMovement::create([
                    'medicine_id' => $medicine->medicine_id,
                    'type' => 'out',
                    'quantity' => $request->quantity,
                    'reference' => $invoice_number,
                    'notes' => 'Sale recorded',
                    'user_id' => Session::get('user_id'),
                ]);

                return $saleRecord;
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
        
        return redirect()->route('sales.index')->with('success', 'Sale recorded successfully. Invoice: ' . $sale->invoice_number);
    }

    public function show($id)
    {
        $sale = Sale::with(['medicine', 'customer'])->findOrFail($id);
        return view('sales.invoice', compact('sale'));
    }

    public function invoice($id)
    {
        $sale = Sale::with(['medicine', 'customer'])->findOrFail($id);
        $settings = [
            'store_name' => Setting::get('store_name', 'Pharmacy ERP'),
            'store_address' => Setting::get('store_address', '123 Health Avenue, Medical City'),
            'store_phone' => Setting::get('store_phone', '+1 (800) 555-0199'),
            'currency' => Setting::get('currency', '$'),
        ];
        return view('sales.invoice', compact('sale', 'settings'));
    }
    
    public function destroy($id)
    {
        $sale = Sale::findOrFail($id);
        $sale->delete();
        return redirect()->route('sales.index')->with('success', 'Sale deleted successfully');
    }
}