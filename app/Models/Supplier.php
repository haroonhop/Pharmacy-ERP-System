<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'suppliers';
    protected $primaryKey = 'supplier_id';
    
    protected $fillable = [
        'supplier_name', 'contact_number'
    ];
    
    public function medicines()
    {
        return $this->hasMany(Medicine::class, 'supplier_id');
    }
    
    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'supplier_id');
    }
}