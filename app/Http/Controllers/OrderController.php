<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
  public function index(){
    $user = auth()->user();
$cart = Cart::with('items.menuitem')->where('user_id', $user->id)->first();
$orders = Order::with('items.menuitem')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
    // Calculate totals
        $subtotal = $cart->items->sum(fn($item) => $item->quantity * $item->price);
        $tax = $subtotal * 0.10; // 10% tax
        $serviceFee = 2.00;
        $total = $subtotal + $tax + $serviceFee;

    return view('admin.orders.index', compact('subtotal','tax','total','orders','serviceFee'));
  }

public function createOrder(Request $request)
{
    try {
        DB::beginTransaction();
        
        $user = auth()->user();
        $cart = Cart::with('items.menuitem')->where('user_id', $user->id)->first();
        
        // Validate cart
        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->back()->with('error', 'Your cart is empty.');
        }
        
        // Calculate totals
        $subtotal = $cart->items->sum(fn($item) => $item->quantity * $item->price);
        $tax = $subtotal * 0.10; // 10% tax
        $serviceFee = 2.00;
        $total = $subtotal + $tax + $serviceFee;
        
        // Create order
        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-' . time() . rand(1000, 9999),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'service_fee' => $serviceFee,
            'total_price' => $total,
            'status' => 'pending',
            'order_type' => $request->input('order_type', 'delivery'), // delivery, pickup, dine_in
            'delivery_time' => $request->input('delivery_time'),
            'special_instructions' => $request->input('special_instructions'),
        ]);
        
        // Create order items
        foreach ($cart->items as $item) {
            $order->items()->create([
                'menu_item_id' => $item->menu_item_id,
               'name' => $item->menuitem->name,
                'quantity' => $item->quantity,
                'price' => $item->price,
             
                
            ]);
        }
        
        // Clear cart
        $cart->items()->delete();
        
        DB::commit();
        
        return redirect()->route('customer.home')->with('success', 'Order placed successfully! Order #' . $order->order_number);
        
    } catch (\Exception $e) {
        DB::rollBack();
         dd( $e->getMessage());
        \Log::error('Order creation failed: ' . $e->getMessage(), [
            'user_id' => auth()->id(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return redirect()->back()->with('error', 'Failed to create order. Please try again.');
    }
}

public function show($id){
    $order = Order::with('items.menuitem')->findOrFail($id);
    return view('admin.orders.show',compact('order'));
}


public function delete($id){
    $order = Order::findOrFail($id);

    
      if ($order->status !== 'pending') {
        return redirect()->back()->with('error', 'Only pending orders can be cancelled.');
    }
    
    $order->delete();
    return redirect()->route('admin.orders.index')->with('success','Order cancelled successfully.');


}










}



























