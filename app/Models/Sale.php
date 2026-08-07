<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $table = 'sales';
    protected $primaryKey = 'sale_id';
    
    protected $fillable = [
        'invoice_number',
        'medicine_id', 
        'customer_id',
        'quantity', 
        'discount',
        'tax',
        'total_price', 
        'payment_method',
        'sale_date'
    ];
    
    protected $casts = [
        'sale_date' => 'date',
        'total_price' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
    ];
    
    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}