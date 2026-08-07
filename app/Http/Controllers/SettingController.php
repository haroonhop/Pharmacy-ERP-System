<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name' => Setting::get('store_name', 'Pharmacy ERP'),
            'store_address' => Setting::get('store_address', '123 Health Avenue, Medical City'),
            'store_phone' => Setting::get('store_phone', '+1 (800) 555-0199'),
            'store_email' => Setting::get('store_email', 'contact@pharmacyerp.com'),
            'currency' => Setting::get('currency', '$'),
            'tax_rate' => Setting::get('tax_rate', '5.0'),
            'low_stock_threshold' => Setting::get('low_stock_threshold', '10'),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'store_name' => 'required|string|max:255',
            'store_address' => 'nullable|string',
            'store_phone' => 'nullable|string|max:50',
            'store_email' => 'nullable|email|max:255',
            'currency' => 'required|string|max:10',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'low_stock_threshold' => 'required|integer|min:1',
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->route('settings.index')->with('success', 'System Settings updated successfully.');
    }
}
