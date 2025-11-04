<?php

namespace App\Http\Controllers\customer;

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
   public function index(){
$menueitems=MenuItem::with('menu')->get();
$menucategories=Menu::all();






    return View('customer.index',compact('menueitems','menucategories'));
   }

public function  show(){
  $menueitems=MenuItem::with('menu')->get();
$menucategories=Menu::all();
    return View('customer.menu',compact('menueitems','menucategories'));

}



}
