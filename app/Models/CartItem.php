<?php

namespace App\Models;

use App\Models\Cart;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $guarded=[];
      public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class);
    }
}
