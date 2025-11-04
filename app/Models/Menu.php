<?php

namespace App\Models;

use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
   protected $guarded= [];
      public function items()
    {
        return $this->hasMany(MenuItem::class);
    }
}
