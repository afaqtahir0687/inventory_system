<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected $fillable = ['name','price','category_id','status','quantity'];


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function invoices()
{
    return $this->belongsToMany(Invoice::class)
                ->withPivot('quantity','price');
}

}
