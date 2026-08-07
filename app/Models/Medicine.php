<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $table = 'medicines';
    protected $primaryKey = 'medicine_id';
    
    protected $fillable = [
        'medicine_name', 
        'barcode', 
        'generic_name', 
        'batch_number', 
        'price', 
        'purchase_price', 
        'expiry_date', 
        'stock_quantity', 
        'reorder_level', 
        'supplier_id', 
        'category_id', 
        'location'
    ];
    
    protected $casts = [
        'expiry_date' => 'date',
        'price' => 'decimal:2',
        'purchase_price' => 'decimal:2',
    ];
    
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    
    public function sales()
    {
        return $this->hasMany(Sale::class, 'medicine_id');
    }
    
    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'medicine_id');
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class, 'medicine_id');
    }
    
    public function isExpired()
    {
        return $this->expiry_date ? $this->expiry_date->isPast() : false;
    }

    public function isNearExpiry($days = 30)
    {
        if (!$this->expiry_date || $this->isExpired()) return false;
        return $this->expiry_date->diffInDays(now()) <= $days;
    }
    
    public function isLowStock()
    {
        $threshold = $this->reorder_level ?? 10;
        return $this->stock_quantity <= $threshold;
    }
}