<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount(['medicines', 'purchases'])->get();
        return view('suppliers.index', compact('suppliers'));
    }
    
    public function create()
    {
        return view('suppliers.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'supplier_name' => 'required',
            'contact_number' => 'required',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);
        
        Supplier::create($request->all());
        return redirect()->route('suppliers.index')->with('success', 'Supplier added successfully');
    }

    public function show($id)
    {
        $supplier = Supplier::with(['medicines', 'purchases.medicine'])->findOrFail($id);
        return view('suppliers.show', compact('supplier'));
    }
    
    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'supplier_name' => 'required',
            'contact_number' => 'required',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);
        
        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());
        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully');
    }
    
    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully');
    }
}