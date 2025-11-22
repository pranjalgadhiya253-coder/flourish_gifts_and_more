@extends('users.layout.master')
@section('content')
<div class="main-methods-frame">
    <div class="payment-methods-frame">
        <h2>Scan to Pay</h2>
        <p class="payment-amount">Amount: ₹{{ $amount }}</p>
        <div class="QRcode">
            {!! QrCode::size(240)->generate($upiUrl) !!}
        </div>
        <div class="payment-upi-id">
            <label>UPI ID :</label> {{ $upiId }}
        </div>
        <div class="phone-payment-link">
        <p class="about-link"><i class="fa-regular fa-circle-dot"></i>If you have trouble paying via QR code or UPI, open this link into Gpay or Paytm on your mobile.</p>
        <a href="#" onclick="showUPILink(event, '{{ $upiUrl }}')">Pay With Link</a>
        <p id="upiText" style="margin-top: 10px; font-weight: bold;"></p>
        </div>
        <a class="payment-done-button" onclick="openUPIPopup()">done <i class="fa-solid fa-arrow-right-long"></i></a>
    </div>
</div>
<div class="upi-popup" id="upiPopup">
    <div class="popup-content">
        <h3>Confirm Order</h3>
        <p>Please Enter your UPI ID for verification:</p>
        <form class="upi_order_form" action="{{ route('upi.order.store') }}"  method="POST">
        @csrf
        <input type="hidden" name="user_id" value="{{ session('user') }}">   
        @php
            $userId = session('user');
            $totalPrice = session('totalPrice_' . $userId, 0);
            $cartItems = session('cartItems_' . $userId, []);
            $cartQuantity = session('cartQuantity_' . $userId, 0);
            $productInfo = implode(', ', array_map(fn($item) => $item['product_name'] . ' - ₹' . $item['product_price'], $cartItems));
        @endphp
        <input type="hidden" name="total_amount" value="{{ $totalPrice }}">
        <input type="hidden" name="total_items" value="{{ $cartQuantity }}">
        <input type="hidden" name="product_info" value="{{ $productInfo }}">

        <input type="hidden" name="status" id="payment_status" value="pending">
        <div class="upi_method" style="display:none;">
            <input type="radio" name="payment_method" value="UPI" onchange="updateStatus()" checked>
        </div>
        <div class="cod_method" style="display:none;">
            <input type="radio" name="payment_method" value="COD" onchange="updateStatus()">
        </div>
        <input type="text" name="upi_id" id="userUpiId" placeholder="Enter your UPI ID" required>
        <div class="popup-buttons">
            <button onclick="confirmOrder(); redirectToOrders(true)">Confirm Order</button>
            <button class="cancle-confirmorder" onclick="closeUPIPopup()"><i class="fa-solid fa-xmark"></i></button>
        </div>
    </form>

    </div>
</div>
@endsection