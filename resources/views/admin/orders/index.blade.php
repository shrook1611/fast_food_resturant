
@section('title','orders');

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Orders Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: black;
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
        .order-card {
            transition: transform 0.2s;
            border: 2px solid #ffc107;
        }
        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .status-pending {
            background-color: #ffc107;
            color: #212529;
        }
        .status-preparing {
            background-color: #0dcaf0;
            color: white;
        }
        .status-ready {
            background-color: #198754;
            color:white;
        }
        .status-delivered {
            background-color: #6c757d;
            color: #fff;
        }
        .status-cancelled {
            background-color: #dc3545;
            color: #fff;
        }
        .order-item {
            background-color: #f8f9fa;
            padding: 8px;
            border-radius: 5px;
            margin-bottom: 5px;
        }
        .stats-card {
            border-left: 4px solid #ffc107;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="text-white mb-0">
                        <i class="bi bi-receipt text-yellow"></i> Orders Management
                    </h1>
                    <div>
                        <a class="btn btn-yellow"  href="{{route('admin.home')}}">
                            <i class="bi bi-arrow-clockwise"></i> Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card stats-card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Pending Orders</h6>
                                <h2 class="mb-0 text-yellow">8</h2>
                            </div>
                            <i class="bi bi-hourglass-split text-yellow" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Preparing</h6>
                                <h2 class="mb-0 text-info">5</h2>
                            </div>
                            <i class="bi bi-fire text-info" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Ready</h6>
                                <h2 class="mb-0 text-success">3</h2>
                            </div>
                            <i class="bi bi-check-circle text-success" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card stats-card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Today's Revenue</h6>
                                <h2 class="mb-0 text-success">$1,245</h2>
                            </div>
                            <i class="bi bi-cash-stack text-success" style="font-size: 2.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <ul class="nav nav-pills mb-4">
            <li class="nav-item">
                <a class="nav-link active bg-yellow text-white" href="#" onclick="filterOrders('all')">All Orders</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="#" onclick="filterOrders('pending')">Pending</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="#" onclick="filterOrders('preparing')">Preparing</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="#" onclick="filterOrders('ready')">Ready</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="#" onclick="filterOrders('delivered')">Delivered</a>
            </li>
        </ul>

        <!-- Orders Grid -->
        <div class="row" id="ordersContainer">
           @if($orders->isEmpty())
              <div class="col-12"></div>
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle"></i> No orders found.
                </div>
                @else
            <!-- Order Card 1 -->
             @foreach($orders as $order)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card order-card shadow-sm">
                    <div class="card-header bg-yellow d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-dark">Order {{$order->order_number}}</h5>
                        <span class="status-badge status-pending">{{$order->status}}</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <p class="mb-1"><i class="bi bi-person-fill text-yellow"></i> <strong>{{auth()->user()->name}}</strong></p>
                            <p class="mb-1 small text-muted"><i class="bi bi-telephone-fill"></i> +1 234 567 8900</p>
                            <p class="mb-1 small text-muted"><i class="bi bi-clock-fill"></i> {{$order->created_at}}</p>
                            <p class="mb-1 small"><i class="bi bi-geo-alt-fill text-yellow"></i> <strong>{{$order->order_type}}</strong></p>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-dark mb-2">Order Items:</h6>
                            @foreach($order->items as $item)
                       
                            <div class="order-item">
                                <div class="d-flex justify-content-between">
                                    <span>{{$item->quantity}}x {{$item->name}}</span>
                                    <strong>{{$item->price}}</strong>
                                </div>
                            </div>
                    @endforeach
                        </div>

                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>{{$order->subtotal}}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax:</span>
                                <span>{{$order->tax}}</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <strong>Total:</strong>
                                <strong class="text-yellow h5">${{$order->total_price}}</strong>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-3 mb-0 small">
                            <i class="bi bi-chat-left-text"></i> <strong>Note:</strong> 
                            {{$order->special_instructions}}
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <div class="d-grid gap-2">
                            <button class="btn btn-yellow" onclick="updateStatus(1234, 'preparing')">
                                <i class="bi bi-fire"></i> Start Preparing
                            </button>
                            <div class="btn-group">
                                <form action="{{route('admin.orders.show', $order->id)}}" method="post">
                                      @csrf
                                <button type="submit" class="btn btn-outline-dark btn-sm">
                                    <i class="bi bi-eye"></i> View
                                </button>
                                </form>
                                <form action="{{ route('admin.orders.delete', $order->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                <button tybe="submit"  class="btn btn-outline-danger btn-sm" >
                                    <i class="bi bi-x-circle"></i> Cancel
                                </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

          @endforeach
        </div>
     
    </div>
   @endif
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function updateStatus(orderId, status) {
            const statusText = status.charAt(0).toUpperCase() + status.slice(1);
            if (confirm(`Update order #${orderId} to ${statusText}?`)) {
                alert(`Order #${orderId} updated to ${statusText}!`);
                // Add your AJAX call here
                // Example: fetch('/admin/orders/' + orderId + '/status', { method: 'POST', ... })
            }
        }

        function viewDetails(orderId) {
            alert(`Viewing details for order #${orderId}`);
            // Redirect to order details page
            // window.location.href = '/admin/orders/' + orderId;
        }

        function cancelOrder(orderId) {
            if (confirm(`Are you sure you want to cancel order #${orderId}?`)) {
                alert(`Order #${orderId} cancelled!`);
                // Add your AJAX call here
            }
        }

        function filterOrders(status) {
            // Remove active class from all nav links
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active', 'bg-yellow', 'text-dark');
                link.classList.add('text-dark');
            });
            
            // Add active class to clicked link
            event.target.classList.add('active', 'bg-yellow', 'text-dark');
            
            alert(`Filtering orders by: ${status}`);
            // Add your filtering logic here
        }

        function refreshOrders() {
            alert('Refreshing orders...');
            location.reload();
        }
    </script>
</body>
</html>

   
