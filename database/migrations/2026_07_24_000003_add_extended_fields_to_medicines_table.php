<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            $table->string('barcode')->nullable()->after('medicine_name');
            $table->string('generic_name')->nullable()->after('barcode');
            $table->string('batch_number')->nullable()->after('generic_name');
            $table->foreignId('category_id')->nullable()->after('supplier_id')->constrained('categories', 'category_id')->nullOnDelete();
            $table->decimal('purchase_price', 10, 2)->nullable()->after('price');
            $table->integer('reorder_level')->default(10)->after('stock_quantity');
            $table->string('location')->nullable()->after('reorder_level');
        });
    }

    public function down(): void
    {
        Schema::table('medicines', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['barcode', 'generic_name', 'batch_number', 'category_id', 'purchase_price', 'reorder_level', 'location']);
        });
    }
};
