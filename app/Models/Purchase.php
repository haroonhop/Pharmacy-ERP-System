<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    protected $table = 'purchases';
    protected $primaryKey = 'purchase_id';
    
    protected $fillable = [
        'supplier_id', 'medicine_id', 'quantity', 'purchase_date'
    ];
    
    protected $casts = [
        'purchase_date' => 'date'
    ];
    
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
    
    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }
}