@include('customer.layouts.head')
  <div class="hero_area">
    <div class="bg-box">
      <img src="images/hero-bg.jpg" alt="">
    </div>
    <!-- header section strats -->
   @include('customer.layouts.header')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .bg-yellow {
            background-color: #ffc107 !important;
        }
        .bg-black {
            background-color: #212529 !important;
        }
        .text-yellow {
            color: #ffc107 !important;
        }
        .border-yellow {
            border-color: #ffc107 !important;
        }
        .btn-yellow {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #212529;
            font-weight: 600;
        }
        .btn-yellow:hover {
            background-color: #e0a800;
            border-color: #d39e00;
            color: #212529;
        }
        .btn-black {
            background-color: #212529;
            border-color: #212529;
            color: #ffc107;
        }
        .btn-black:hover {
            background-color: #000;
            border-color: #000;
        }
        .item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        .qty-btn {
            width: 35px;
            height: 35px;
            padding: 0;
            font-size: 1.2rem;
        }
        .qty-input {
            width: 50px;
            text-align: center;
            border: 2px solid #ffc107;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="text-white">
                    <i class="bi bi-basket2-fill text-yellow"></i> Your Order
                </h1>
            </div>
        </div>
        @include('admin.layouts.alert')
@if(!$cart || $cart->items->isEmpty())
<div class="row">
    <div class="col-12 text-center">
        <h3 class="text-white">Your cart is empty!</h3>
        <p class="text-white">Browse our menu and add delicious items to your order.</p>
        <a href="{{route('customer.home')}}" class="btn btn-yellow mt-3">
            <i class="bi bi-arrow-left"></i> Back to Menu
        </a>
    </div>
</div>
@else
        <div class="row">
            <!-- Cart Items -->
            <div class="col-lg-8 mb-4">
                <div class="card border-yellow shadow-sm">
                    <div class="card-header bg-yellow">
                        @if(!$cart || $cart->items->isEmpty())
                        <h5 class="mb-0 text-dark">
                            <i class="bi bi-receipt"></i> Order Items (<span id="itemCount">0</span>)
                        </h5>
                      
                        @else
                        <h5 class="mb-0 text-dark">
                            <i class="bi bi-receipt"></i> Order Items (<span id="itemCount">{{$cart->items->count()}}</span>)
                        </h5>
                        @endif
                    </div>
                    <div class="card-body" id="cartItems">
                        <!-- Item 1 -->
                         @foreach($cart->items as $item)
                       
                      
                        <div class="cart-item border-bottom pb-3 mb-3">
                            <div class="row align-items-center">
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center">
                                        <img src="{{asset('Storage/'.$item->image)}}" alt="Burger" class="item-img me-3">
                                        <div>
                                            <h6 class="mb-1">{{$item->name}}</h6>
                                            <small class="text-muted">{{$item->description}}</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2 text-center mt-2 mt-md-0">
                                    <strong class="text-yellow">{{$item->price}}</strong>
                                </div>
                                <div class="col-md-3 text-center mt-2 mt-md-0">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <button class="btn btn-outline-dark qty-btn" onclick="updateQty(this, -1)">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <input type="text" class="form-control qty-input mx-2" value="{{$item->quantity}}" readonly>
                                        <button class="btn btn-outline-dark qty-btn" onclick="updateQty(this, 1)">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-2 text-center mt-2 mt-md-0">
                                    <div>
                                        <strong class="item-total">{{$total}}$</strong>
                                        <a  href="{{route('customer.deleteItem',$item->id)}}"  class="btn btn-sm btn-dark ms-2" >
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>

            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card border-2 border-dark shadow">
                    <div class="card-header bg-black text-yellow">
                        <h5 class="mb-0">
                            <i class="bi bi-calculator"></i> Order Summary
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span id="subtotal">{{$subtotal}}$</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Tax (10%):</span>
                            <span id="tax">{{$tax}}$</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Service Fee:</span>
                            <span>{{$serviceFee}}$</span>
                        </div>
                        <hr class="border-yellow border-2">
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total:</strong>
                            <strong class="text-yellow h4" id="total">{{$order_total}}$</strong>
                        </div>

 <form action="{{ route('customer.createOrder') }}" method="POST">
    @csrf
    
    <div class="mb-3">
        <label class="form-label fw-bold">
            <i class="bi bi-clock"></i> Delivery Time
        </label>
        <select class="form-select border-yellow" name="delivery_time">
            <option value="ASAP (30-45 min)" selected>ASAP (30-45 min)</option>
            <option value="1:00 PM">1:00 PM</option>
            <option value="1:30 PM">1:30 PM</option>
            <option value="2:00 PM">2:00 PM</option>
            <option value="2:30 PM">2:30 PM</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">
            <i class="bi bi-house-door"></i> Order Type
        </label>
        <select class="form-select border-yellow" name="order_type" required>
            <option value="delivery" selected>Delivery</option>
            <option value="pickup">Pickup</option>
            <option value="dine_in">Dine In</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold">
            <i class="bi bi-chat-left-text"></i> Special Instructions
        </label>
        <textarea name="special_instructions" 
                  class="form-control border-yellow" 
                  rows="3" 
                  placeholder="Any special requests? (allergies, preferences, etc.)"></textarea>
    </div>
    
    <button type="submit" class="btn btn-yellow text-dark w-100 mb-2">
        <i class="bi bi-check2-circle"></i> Place Order
    </button>
</form>



              <a href="{{route('customer.menu')}}" class="btn btn-outline-dark w-100">
                            <i class="bi bi-arrow-left"></i> Back to Menu
                        </a>
                    </div>
                </div>

            
               
            </div>
        </div>
    </div>
@endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateQty(btn, change) {
            const qtyInput = btn.parentElement.querySelector('.qty-input');
            let qty = parseInt(qtyInput.value);
            qty = Math.max(1, qty + change);
            qtyInput.value = qty;
            
            // Update item total
            const cartItem = btn.closest('.cart-item');
            const price = parseFloat(cartItem.querySelector('.text-yellow').textContent.replace('$', ''));
            const itemTotal = cartItem.querySelector('.item-total');
            itemTotal.textContent = '$' + (price * qty).toFixed(2);
            
            updateTotals();
        }

        function removeItem(btn) {
            if (confirm('Remove this item from your order?')) {
                btn.closest('.cart-item').remove();
                updateTotals();
                updateItemCount();
            }
        }

        function updateTotals() {
            let subtotal = 0;
            document.querySelectorAll('.item-total').forEach(el => {
                subtotal += parseFloat(el.textContent.replace('$', ''));
            });
            
            const tax = subtotal * 0.1;
            const serviceFee = 2.00;
            const total = subtotal + tax + serviceFee;
            
            document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('tax').textContent = '$' + tax.toFixed(2);
            document.getElementById('total').textContent = '$' + total.toFixed(2);
        }

        function updateItemCount() {
            const count = document.querySelectorAll('.cart-item').length;
            document.getElementById('itemCount').textContent = count;
        }

        function placeOrder() {
            alert('Order placed successfully! 🎉\n\nYour delicious meal will arrive soon!');
        }
    </script>
</body>
</html>





