@extends('users.layout.master')
@section('content')
<div class="orders-loader" id="orders-loader">
    <img src="{{asset('images/order-loder.gif')}}" alt="Loading" class="orders-loading-gif">
    <h3>Order Placed Successfully</h3>
</div>
<div class="page_path bg-light p-3 rounded shadow-sm mb-4">
    <p class="page_path_name text-primary font-weight-bold">
        <a href="{{route('home')}}" class="text-decoration-none">Home</a> 
        <i class="fa-solid fa-angle-right"></i> 
        <a href="{{route('cart')}}" class="text-decoration-none">Cart</a> 
        <i class="fa-solid fa-angle-right"></i> 
        <a href="{{route('orders')}}" class="text-decoration-none">Your Orders</a>
    </p>
</div>

<div class="container bg-white p-4 rounded shadow-lg">
    @if(session()->has('user'))
        <h3 class="mb-3 text-secondary">Your Orders</h3>
        <div id="orders-container">
            @if($orders->count() > 0)
                @foreach($orders as $order)
                    <div class="order-card card mb-4 border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title text-dark">Order ID: {{ $order->id }}</h5>

                            <div class="main-order-user-info">
                                <div class="main-order-user-info-labels">
                                    <p>Sold To:</p>
                                    <p>Phone Number:</p>
                                    <p>Delivery Address:</p>
                                </div>
                                <div class="main-order-user-info-values">
                                    <p>{{ $order->register->first_name }} {{ $order->register->last_name }}</p>
                                    <p>{{ $order->register->phone }}</p>
                                    <p>{{ $order->register->address }}</p>
                                </div>
                                <div class="main-order-user-info-amount">
                                    <h4>₹{{ $order->total_amount }}</h4>
                                </div>
                                <div class="main-order-user-payment-status
                                    {{ $order->status == 'pending' ? 'status-pending' : '' }} 
                                    {{ $order->status == 'confirm' ? 'status-confirm' : '' }} 
                                    {{ $order->status == 'cancel' ? 'status-cancel' : '' }}">
                                    <h4>{{ $order->status }}</h4>
                                </div>
                            </div>
                            @if($order->courier)
                            <div class="delivery-details-section">
                                <div class="delivery-details-section-value">
                                    <p>Courier:</p>
                                    <p>Delivery Status:</p>
                                    <p>Expected Delivery:</p>
                                </div>
                                <div>
                                    <p>{{ $order->courier->courier_name }}</p>
                                    <p>{{ $order->courier->status }}</p>
                                    <p>{{ \Carbon\Carbon::parse($order->courier->expected_delivery)->format('d-m-Y') }}</p>
                                   
                                </div>
                            </div>
                            @endif
                            <button class="btn btn-outline-primary btn-sm order-toggle-btn" onclick="toggleDetails(this)">View Details ▼</button>
                            <div class="order-details mt-3" style="display: none;">
                                <div class="other-order-details-section">
                                    <div class="other-order-details-label">
                                        <strong>Patment Method:</strong>
                                        <strong>Total Items:</strong>
                                        <strong>Product Info:</strong>
                                    </div>
                                    <div class="other-order-details-values">
                                        <p> {{ $order-> payment_method }}</p>
                                        <p>{{ $order->total_items }}</p>
                                        <p>{!! str_replace(',', ',<br>', $order->product_info ) !!}</p>
                                    </div>
                                </div>
                                @if(empty($order->cancel_reason) && $order->courier && $order->courier->status != 'Out for Delivery' && $order->courier->status != 'Delivered' && $order->courier->status != 'Returned' && !empty($order->courier->return_reason))
                                <form action="{{ route('order.cancelStatus', $order->id) }}" method="POST" id="cancelOrderForm-{{ $order->id }}">
                                @csrf
                                <button type="button" class="order-cancel-button" >Cancel Order</button>
                                    <div id="cancelReasonSection-{{ $order->id }}" class="cancel-reason-section" style="display: none;">
                                        <p><strong>Why do you want to return?</strong></p>
                                        <label><input type="radio" name="cancel_reason" value="Changed my mind" style="margin-bottom:2%"> Changed my mind</label><br>
                                        <label><input type="radio" name="cancel_reason" value="Ordered by mistake" style="margin-bottom:2%"> Ordered by mistake</label><br>
                                        <label><input type="radio" name="cancel_reason" value="Found a better price" style="margin-bottom:2%"> Found a better price</label><br>
                                        <label><input type="radio" name="cancel_reason" value="Item is no longer needed" style="margin-bottom:2%"> Item is no longer needed</label><br>
                                        <input type="hidden" name="selected_reason" id="selected_reason_{{ $order->id }}">
                                        <button type="submit" class="confirm-cancel-button" disabled>Confirm Cancellation</button>
                                    </div>
                                </form>
                                @elseif(!empty($order->cancel_reason))
                                    <div class="courier-return-reason-section">
                                        <button type="button" class="cancel-reason-title" >Canceled</button>
                                        <p class="courier-cancel-reason"><strong>Cancellation Reason:</strong> {{ $order->cancel_reason }}</p>
                                    </div>
                                @endif
                                @if(empty($order->cancel_reason) && $order->courier && $order->courier->is_received == 1 && empty($order->courier->return_reason) && $order->courier->status == 'Delivered')
                                <form action="{{ route('return.order.method', ['order_id' => $order->id]) }}" method="POST" id="returnOrderForm-{{ $order->id }}">
                                @csrf
                                <button type="button" class="order-return-button" >Return Order</button>
                                <div id="returnReasonSection-{{ $order->id }}" class="return-reason-section" style="display: none;">
                                    <p><strong>Why do you want to return this order?</strong></p>
                                    <label><input type="radio" name="return_reason" value="Received an Incorrect Item Instead of What Was Ordered" style="margin-bottom:2%"> Received an Incorrect Item Instead of What Was Ordered</label><br>
                                    <label><input type="radio" name="return_reason" value="Item Arrived Damaged or Defective" style="margin-bottom:2%"> Item Arrived Damaged or Defective</label><br>
                                    <label><input type="radio" name="return_reason" value="The Product Received Does Not Match the Description or Images Provided" style="margin-bottom:2%"> The Product Received Does Not Match the Description or Images Provided</label><br>
                                    <label><input type="radio" name="return_reason" value="The Product Is of Poor Quality or Not as Expected" style="margin-bottom:2%"> The Product Is of Poor Quality or Not as Expected</label><br>

                                    <input type="hidden" name="selected_reason" id="selected_reason_{{ $order->id }}">
                                </div>
                                <div id="upiIdSection-{{ $order->id }}" class="upi-id-section" style="display: none;">
                                    <label for="upi_id_{{ $order->id }}"><strong>Enter your UPI ID for the refund:</strong></label><br>
                                    <input class="custo_upi_id" type="text" name="upi_id" id="upi_id_{{ $order->id }}" required><br>
                                    <button type="submit" class="confirm-return-button" disabled>Confirm Return</button>
                                </div>
                                </form>
                                @elseif(!empty($order->courier->return_reason) && empty($order->upi_id))
                                    <form action="{{ route('return.order.method', ['order_id' => $order->id]) }}" method="POST" id="returnOrderForm-{{ $order->id }}">
                                    @csrf
                                    <p><strong>Return Reason:</strong> {{ $order->courier->return_reason }}
                                    <label for="upi_id_{{ $order->id }}"><strong>Enter your UPI ID for the refund:</strong></label><br>
                                    <input class="custo_upi_id" type="text" name="upi_id" id="upi_id_{{ $order->id }}" required><br>
                                    <button type="submit" class="confirm-return-button">Confirm Return</button>
                                    </form>
                                @elseif(!empty($order->courier->return_reason) && !empty($order->upi_id))
                                    <p><strong>Return Reason:</strong> {{ $order->courier->return_reason }}</p>
                                    <p><strong>Your UPI ID:</strong> {{ $order->upi_id }}</p>
                                    <form action="{{ route('return.order.method', ['order_id' => $order->id]) }}" method="POST" id="returnOrderForm-{{ $order->id }}">
                                    @csrf
                                    <button type="submit" class="confirm-return-button">Confirm Return</button>
                                    </form>
                                @endif
                            </div>
                            </div>
                            </div>
                @endforeach
            @else
               <p class="empty-orders">No orders found.</p>
            @endif
        </div>
    @else
        <p class="text-center">Please <a href="{{ url('/login_form') }}" class="text-primary">log in</a> to view your profile.</p>
    @endif
</div>    
@endsection