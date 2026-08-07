<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Supplier;
use App\Models\Medicine;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create Admin User
        $admin = User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);
        
        // Create Pharmacist User
        $pharmacist = User::create([
            'username' => 'pharmacist',
            'password' => Hash::make('pharm123'),
            'role' => 'pharmacist'
        ]);
        
        // Create Suppliers
        $supplier1 = Supplier::create([
            'supplier_name' => 'MediSource Ltd',
            'contact_number' => '0712345678'
        ]);
        
        $supplier2 = Supplier::create([
            'supplier_name' => 'PharmaDistributors',
            'contact_number' => '0723456789'
        ]);
        
        // Create Medicines with proper supplier_id
        Medicine::create([
            'medicine_name' => 'Paracetamol 500mg',
            'price' => 2.50,
            'expiry_date' => now()->addMonths(6),
            'stock_quantity' => 100,
            'supplier_id' => $supplier1->supplier_id  // Use the actual ID
        ]);
        
        Medicine::create([
            'medicine_name' => 'Amoxicillin 250mg',
            'price' => 5.00,
            'expiry_date' => now()->addMonths(3),
            'stock_quantity' => 50,
            'supplier_id' => $supplier1->supplier_id
        ]);
        
        Medicine::create([
            'medicine_name' => 'Vitamin C 1000mg',
            'price' => 3.75,
            'expiry_date' => now()->addMonths(12),
            'stock_quantity' => 75,
            'supplier_id' => $supplier2->supplier_id
        ]);
    }
}