@extends('users.layout.master')
@section('content')
<div class="cart-page-header">
    <a href="{{route('home')}}"><img clss="cart_logo" src="{{asset('images/logo.png')}}" alt="logo"></a>
    <a href="{{route('userprofile')}}"><i class="fa-solid fa-user"></i></a>
</div>
<div class="tab-container">
@if(count($cartItems) > 0)
<div id="tab1" class="tab-content active">
<div class="main-cart-section">
    <div class="main-cart-items">
        @foreach($cartItems as $item)
        <div class="cart-frame" id="cart-item-{{ $item->id }}">
            <input type="hidden" name="{{ $item->product_id }}">
            <div class="cart-item-img">
                @if($item->product_type == 'macrame')
                    <a href="{{ url('macrame_details/' . $item->product_id) }}"><img src="{{ asset('images/macrameproducts/'.$item->product_image) }}" alt="{{ $item->product_name }}"></a>
                @elseif($item->product_type == 'plant')
                    <a href="{{url('plant_details/'.$item->product_id)}}"><img src="{{ asset('images/plants/'.$item->product_image) }}" alt="{{ $item->product_name }}"></a>
                @elseif($item->product_type == 'giftbox')
                    <a href="{{url('giftboxhampers_details/'.$item->product_id)}}"><img src="{{ asset('images/giftboxhampers/'.$item->product_image) }}" alt="{{ $item->product_name }}"></a>
                @elseif($item->product_type == 'customized')
                    <a href="{{url('customizedproduct_details/'.$item->product_id)}}"><img src="{{ asset('images/customizedproducts/'.$item->product_image) }}" alt="{{ $item->product_name }}"></a>
                @elseif($item->product_type == 'beauty')
                    <a href="{{url('beautyandgrooming_details/'.$item->product_id)}}"><img src="{{ asset('images/beautyandgrooming/'.$item->product_image) }}" alt="{{ $item->product_name }}"></a>
                @else
                    <img src="{{ asset('images/default/'.$item->product_image) }}" alt="{{ $item->product_name }}">
                @endif
            </div>
            <div class="cart-item-name">
                <h2>{{ $item->product_name }}</h2>
                <div class="cart-custom-name">
                    <p>Brand:  {{ $item->brand_name }}</p>
                    @if(!empty($item->custom_name))
                        <p class="custom-name-div">Custom Name: {{ $item->custom_name }}</p>
                    @endif
                </div>
                <div class="price-quantity">
                    <div class="cart-item-price">
                        <h4>₹{{ $item->product_price }}</h4>
                    </div>
                    <div class="quantity-button">
                        <form action="{{ route('cart.decrease', ['id' => $item->id]) }}" method="POST" class="inline-form" id="decrease-form-{{ $item->id }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-warning">-</button>
                        </form>

                        <span id="quantity-{{ $item->id }}">{{ $item->quantity }}</span> 

                        <form action="{{ route('cart.increase', ['id' => $item->id]) }}" method="POST" class="inline-form" id="increase-form-{{ $item->id }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">+</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="cart-item-remove">
                <a href="{{ route('cart.remove', ['id' => $item->id]) }}"><i class="fa-regular fa-circle-xmark"></i></a>
            </div>
        </div>
        @endforeach
        <div class="tab-buttons">
            <button onclick="showTab(1)" style="display: none;">Tab 1</button>
            <button onclick="showTab(2)" class="placeorder-cart">place order</button>
            <button onclick="showTab(3)" style="display: none;">Tab 3</button>
        </div>
    </div>
    <div class="items-total-price">
        <div class="main-bill-frame">
            <p class="cart-spacing"></p>
            <p class="cart-bill-title">PRICE DETAILS</p>
            <div class="price-details">
                <div class="bill-left-side">
                    <p class="bill-highlight">Items:</p>
                    <p class="bill-highlight">Price:</p>
                    <p>Platform Fee:</p>
                    <p>Delivery Charges:</p>
                    <h3 class="bill-highlight">Total:</h3>
                </div>
                <div class="bill-right-side">
                    <p class="bill-highlight">{{ session('cartQuantity_' . session('user'), 0) > 0 ? session('cartQuantity_' . session('user'), 0) : '' }}</p>
                    <p class="bill-highlight">₹{{ $itemtotalPrice }}</p>
                    <p>₹3</p>
                    <p>₹40</p>
                    <h3 class="bill-highlight">₹{{ $totalPrice }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<div id="tab2" class="tab-content">
<div class="main-cart-section">
    <div class="main-cart-items">
        <div class="tab2-user-info"> 
            <div class="tab2-user-info-values">
                <div class="tab2-user-info-index">
                    <h4>Login</h4>
                    <p>+91{{session('userphone')}}</p>
                </div>
                <div class="tab2-user-info-edit-button">
                    <button id="updateuserphoneopenform">Change</button>
                </div>
            </div>
            <div class="update-user-phone-form" id="updateuserphoneform">
            <form action="{{ route('user_phone_address_update') }}" method="POST">
                @csrf
                <h3>Change Phone No</h3>
                <input type="hidden" name="id" value="{{ session('user') }}">
                <input type="tel" name="phone" value="{{ session('userphone') }}" required>
                <input type="submit" value="Done">
            </form>
            </div>
        </div>
        <div class="tab2-user-info"> 
            <div class="tab2-user-info-values">
                <div class="tab2-user-info-index">
                    <h4>Delivery Address</h4>
                    <p>{{session('useraddress')}}</p>
                </div>
                <div class="tab2-user-info-edit-button">
                    <button id="updateuseraddressopenform">Change</button>
                </div>
            </div>
            <div class="update-user-phone-form" id="updateuseraddressform">
            <form action="{{ route('user_phone_address_update') }}" method="POST">
                @csrf
                <h3>Change Delivery Address</h3>
                <input type="hidden" name="id" value="{{ session('user') }}">
                <input type="text" name="address" value="{{ session('useraddress') }}" required>
                <input type="submit" value="Done">
            </form>
            </div>
        </div>
        <div class="tab2-user-info"> 
            <div class="tab2-user-info-values">
                <div class="tab2-user-info-index">
                    <h4>Items</h4>
                    <div class="cart-item-check">  
                        <div class="cart-item-name-check" style="margin-bottom: 2%;">ITEMS NAME</div>
                        <div class="cart-item-quentity-check">QUANTITY</div>
                    </div>
                    @foreach($cartItems as $item)
                    <div class="cart-item-check">  
                        <div class="cart-item-name-check">{{ $item->product_name }}</div>
                        <div class="cart-item-quentity-check">{{ $item->quantity }}</div>
                    </div>
                    @endforeach
                </div>
                <div class="tab2-user-info-edit-button">
                    <button onclick="showTab(1)" id="updateuseraddressopenform">Change</button>
                </div>
            </div>
        </div>
        <div class="tab-buttons">
            <button onclick="showTab(1)" class="back_tab"><i class="fa-solid fa-arrow-left"></i>back</button>
            <button onclick="showTab(3)" class="payment-countinu-button">continue</button>
        </div>
    </div>
    <div class="items-total-price">
        <div class="main-bill-frame">
            <p class="cart-spacing"></p>
            <p class="cart-bill-title">PRICE DETAILS</p>
            <div class="price-details">
                <div class="bill-left-side">
                    <p class="bill-highlight">Items:</p>
                    <p class="bill-highlight">Price:</p>
                    <p>Platform Fee:</p>
                    <p>Delivery Charges:</p>
                    <h3 class="bill-highlight">Total:</h3>
                </div>
                <div class="bill-right-side">
                    <p class="bill-highlight">{{ session('cartQuantity_' . session('user'), 0) > 0 ? session('cartQuantity_' . session('user'), 0) : '' }}</p>
                    <p class="bill-highlight">₹{{ $itemtotalPrice }}</p>
                    <p>₹3</p>
                    <p>₹40</p>
                    <h3 class="bill-highlight">₹{{ $totalPrice }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<div id="tab3" class="tab-content">
    <div class="main-cart-section">
        <div class="main-cart-items">
            <div class="tab2-user-info"> 
                <div class="tab2-user-info-values">
                    <div class="tab2-user-info-index">
                        <h4>Login</h4><i class="fa-solid fa-circle-check"></i>
                        <p>+91{{session('userphone')}}</p>
                    </div>
                </div>
            </div>
            <div class="tab2-user-info"> 
                <div class="tab2-user-info-values">
                    <div class="tab2-user-info-index">
                        <h4>Delivery Address</h4><i class="fa-solid fa-circle-check"></i>
                        <p>{{session('useraddress')}}</p>
                    </div>
                </div>
            </div>
            <div class="tab2-user-info"> 
                <div class="tab2-user-info-values">
                    <div class="tab2-user-info-index">
                        <h4>Payment Method</h4>

                        <!-- QR Code Generation Section -->
                        <div class="generate_OR" style="display: none;">
                            <form action="{{ route('payment.qrcode') }}" method="POST">
                                @csrf
                                <input type="hidden" name="amount" value="{{ $totalPrice }}">
                                <button  class="generate_OR_button" type="submit">Generate QR Code</button>
                            </form>
                        </div>
                        <form class="order_form" action="{{ route('order.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ session('user') }}">
                            <input type="hidden" name="total_amount" value="{{ $totalPrice }}">
                            <input type="hidden" name="total_items" value="{{ session('cartQuantity_' . session('user'), 0) > 0 ? session('cartQuantity_' . session('user'), 0) : '' }}">
                            <input type="hidden" name="product_info" value="{{ implode(', ', $cartItems->map(fn($item) => $item->product_name . ' - ₹' . $item->product_price)->toArray()) }}">
                            <input type="hidden" name="status" id="payment_status" value="pending">  
                            <div class="upi_method">
                                <input type="radio" name="payment_method" value="UPI" onchange="updateStatus()">UPI
                            </div>
                            <div class="cod_method">
                                <input type="radio" name="payment_method" value="COD" onchange="updateStatus()">Cash on Delivery
                            </div>          
                    </div>
                </div>
            </div>
            <div class="tab-buttons">
                <button onclick="showTab(2)" class="back_tab"><i class="fa-solid fa-arrow-left"></i>back</button>
                <button type="submit" class="payment-submit-button" style="display: none;" onclick="redirectToOrders(true)">Payment</button>
            </div>
            </form>
        </div>
        <div class="items-total-price">
            <div class="main-bill-frame">
                <p class="cart-spacing"></p>
                <p class="cart-bill-title">PRICE DETAILS</p>
                <div class="price-details">
                    <div class="bill-left-side">
                        <p class="bill-highlight">Items:</p>
                        <p class="bill-highlight">Price:</p>
                        <p>Platform Fee:</p>
                        <p>Delivery Charges:</p>
                        <h3 class="bill-highlight">Total:</h3>
                    </div>
                    <div class="bill-right-side">
                        <p class="bill-highlight">{{ session('cartQuantity_' . session('user'), 0) > 0 ? session('cartQuantity_' . session('user'), 0) : '' }}</p>
                        <p class="bill-highlight">₹{{ $itemtotalPrice }}</p>
                        <p>₹3</p>
                        <p>₹40</p>
                        <h3 class="bill-highlight">₹{{ $totalPrice }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@else
    <p class="empty-cart">Your cart is empty.</p>
@endif
</div>
@endsection
