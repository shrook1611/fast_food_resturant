<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
 

public function addToCart(Request $request,$id){
$menuitem=MenuItem::findorFail($id);
 if (!$menuitem) {
    return redirect()->back()->with('error', 'Menu item not found.');}
 $user = auth()->user();
    if(!$user){
        return redirect()->route('login')->with('error','Please login to add items to your cart.');
    }
$cart=Cart::firstOrCreate(
    ['user_id'=>$user->id],
   
);

$item =$cart->items()->where('menu_item_id',$menuitem->id)->first();
if($item){
   $item->update([
                'quantity' => $item->quantity + 1,
                'price' => $menuitem->price * ($item->quantity + 1),

            ]);
}else{
    $cart->items()->create([
        'menu_item_id'=>$menuitem->id,
        'quantity'=>1,
        'price'=>$menuitem->price,
        'image'=>$menuitem->image,
       
    ]);
}

return redirect()->route('customer.menu')->with('success','Item added to cart successfully.');

}


  public function index(){

    $cart=Cart::with('items.menuitem')->where('user_id',auth()->user()->id)->first();
    $total=0;
    if($cart){
    foreach($cart->items as $item){
        $total +=$item->price * $item->quantity;

    }
    }
      $subtotal = $cart->items->sum(fn($item) => $item->quantity * $item->price);
        $tax = $subtotal * 0.10; // 10% tax
        $serviceFee = 2.00;
        $order_total = $subtotal + $tax + $serviceFee;
    return view("customer.cart",compact("cart","total","subtotal","tax","serviceFee","order_total"));
   }

   public function deteteItem($id){

 $item = CartItem::findOrFail($id);
    $item->delete();

    return redirect()->back()->with('success', 'Product removed from cart successfully');


   }




}
