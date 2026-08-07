<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Supplier;
use App\Models\Medicine;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Users (Preserving existing demo credentials)
        $admin = User::firstOrCreate(
            ['username' => 'admin'],
            ['password' => Hash::make('admin123'), 'role' => 'admin']
        );

        $pharmacist = User::firstOrCreate(
            ['username' => 'pharmacist'],
            ['password' => Hash::make('pharmacy123'), 'role' => 'pharmacist']
        );

        // 2. Seed Settings
        Setting::set('store_name', 'PharmERP Care Pharmacy');
        Setting::set('store_address', '742 Evergreen Terrace, Medical District');
        Setting::set('store_phone', '+1 (800) 555-0199');
        Setting::set('store_email', 'contact@pharmerp.com');
        Setting::set('currency', '$');
        Setting::set('tax_rate', '5.0');
        Setting::set('low_stock_threshold', '10');

        // 3. Seed Categories
        $cat1 = Category::firstOrCreate(['name' => 'Antibiotics'], ['description' => 'Antibacterial prescription medicines']);
        $cat2 = Category::firstOrCreate(['name' => 'Pain Relievers'], ['description' => 'Analgesics and anti-inflammatory drugs']);
        $cat3 = Category::firstOrCreate(['name' => 'Cardiovascular'], ['description' => 'Heart and blood pressure care']);
        $cat4 = Category::firstOrCreate(['name' => 'Vitamins & Supplements'], ['description' => 'Daily wellness and nutritional supplements']);

        // 4. Seed Customers
        $cust1 = Customer::firstOrCreate(['name' => 'Alice Johnson'], ['phone' => '+1-555-0101', 'email' => 'alice@example.com', 'address' => '12 Park Ave, NY']);
        $cust2 = Customer::firstOrCreate(['name' => 'Robert Smith'], ['phone' => '+1-555-0102', 'email' => 'robert@example.com', 'address' => '45 Oak St, NY']);

        // 5. Seed Suppliers (Preserving existing)
        $supplier1 = Supplier::firstOrCreate(
            ['supplier_name' => 'PharmaCorp Global'],
            ['contact_number' => '+1-800-555-0199', 'email' => 'orders@pharmacorp.com', 'address' => '100 Industry Way']
        );

        $supplier2 = Supplier::firstOrCreate(
            ['supplier_name' => 'MedLife Care'],
            ['contact_number' => '+1-800-555-0144', 'email' => 'sales@medlifecare.com', 'address' => '25 Health Boulevard']
        );

        // 6. Seed Medicines (Preserving existing names & IDs)
        $med1 = Medicine::firstOrCreate(
            ['medicine_name' => 'Amoxicillin 500mg'],
            [
                'barcode' => '890123456701',
                'generic_name' => 'Amoxicillin Trihydrate',
                'batch_number' => 'BATCH-AMX-01',
                'price' => 15.50,
                'purchase_price' => 10.00,
                'expiry_date' => now()->addYear(),
                'stock_quantity' => 100,
                'reorder_level' => 15,
                'supplier_id' => $supplier1->supplier_id,
                'category_id' => $cat1->category_id,
                'location' => 'Rack A-1'
            ]
        );

        $med2 = Medicine::firstOrCreate(
            ['medicine_name' => 'Paracetamol 650mg'],
            [
                'barcode' => '890123456702',
                'generic_name' => 'Acetaminophen',
                'batch_number' => 'BATCH-PCM-02',
                'price' => 5.00,
                'purchase_price' => 2.50,
                'expiry_date' => now()->addMonths(6),
                'stock_quantity' => 200,
                'reorder_level' => 20,
                'supplier_id' => $supplier1->supplier_id,
                'category_id' => $cat2->category_id,
                'location' => 'Rack A-2'
            ]
        );

        $med3 = Medicine::firstOrCreate(
            ['medicine_name' => 'Ibuprofen 400mg'],
            [
                'barcode' => '890123456703',
                'generic_name' => 'Ibuprofen Acid',
                'batch_number' => 'BATCH-IBU-03',
                'price' => 8.50,
                'purchase_price' => 4.00,
                'expiry_date' => now()->subDays(5), // Expired for testing
                'stock_quantity' => 4, // Low stock for testing
                'reorder_level' => 10,
                'supplier_id' => $supplier2->supplier_id,
                'category_id' => $cat2->category_id,
                'location' => 'Rack B-1'
            ]
        );

        $med4 = Medicine::firstOrCreate(
            ['medicine_name' => 'Vitamin C 1000mg Effervescent'],
            [
                'barcode' => '890123456704',
                'generic_name' => 'Ascorbic Acid',
                'batch_number' => 'BATCH-VITC-04',
                'price' => 12.00,
                'purchase_price' => 7.00,
                'expiry_date' => now()->addDays(20), // Near expiry for testing
                'stock_quantity' => 45,
                'reorder_level' => 10,
                'supplier_id' => $supplier2->supplier_id,
                'category_id' => $cat4->category_id,
                'location' => 'Shelf C-3'
            ]
        );

        // 7. Seed Purchases (Preserving existing logic)
        if (Purchase::count() === 0) {
            Purchase::create([
                'supplier_id' => $supplier1->supplier_id,
                'medicine_id' => $med1->medicine_id,
                'quantity' => 100,
                'purchase_date' => now()->subDays(10)->format('Y-m-d'),
            ]);
        }

        // 8. Seed Sales (Preserving existing logic)
        if (Sale::count() === 0) {
            Sale::create([
                'invoice_number' => 'INV-' . date('Ymd') . '-1001',
                'medicine_id' => $med1->medicine_id,
                'customer_id' => $cust1->customer_id,
                'quantity' => 5,
                'discount' => 0,
                'tax' => 0,
                'total_price' => 77.50,
                'payment_method' => 'Cash',
                'sale_date' => now()->subDays(2)->format('Y-m-d'),
            ]);
        }
    }
}
