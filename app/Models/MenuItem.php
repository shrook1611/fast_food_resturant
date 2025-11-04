<?php

namespace App\Models;

use App\Models\Menu;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $guarded=[];
   public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
