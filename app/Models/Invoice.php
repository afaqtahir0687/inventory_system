<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'customer_name',
        'total_amount',
        'remarks',
        'invoice_date',
    ];

public function products()
{
    return $this->belongsToMany(Product::class)
                ->withPivot('quantity','price')
                ->withTimestamps();
}


    
}
