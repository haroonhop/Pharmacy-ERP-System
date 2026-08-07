<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $table = 'stock_movements';
    protected $primaryKey = 'movement_id';

    protected $fillable = [
        'medicine_id',
        'type',
        'quantity',
        'reference',
        'notes',
        'user_id',
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
