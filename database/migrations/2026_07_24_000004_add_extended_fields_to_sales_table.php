<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->string('invoice_number')->nullable()->after('sale_id');
            $table->foreignId('customer_id')->nullable()->after('medicine_id')->constrained('customers', 'customer_id')->nullOnDelete();
            $table->decimal('discount', 10, 2)->default(0)->after('quantity');
            $table->decimal('tax', 10, 2)->default(0)->after('discount');
            $table->string('payment_method')->default('Cash')->after('total_price');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn(['invoice_number', 'customer_id', 'discount', 'tax', 'payment_method']);
        });
    }
};
