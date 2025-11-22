@extends('admin.layout.admin-master')

@section('content')
<div class="main-admin-panel-body">
    <div class="page_path">
      <p class="page_path_name">
        <a href="{{route('orders_crud')}}" style="text-decoration: none;color: #666666;">Order Crud</a> <i class="fa-solid fa-angle-right"></i> <a href="{{route('updatetracking')}}" style="text-decoration: none;color: #666666;">Update Assign Curiers Tracking Table</a> <i class="fa-solid fa-angle-right"></i> Update Assign Courier Tracking System
      </p>
    </div>
    <div class="assign-courier-section">
        <div class="courier-assign-info-section">
            <h2>Courier Details for Order #{{ $order->id }}</h2>
            <hr>
            <hr>
            <div class="assign-order-info">
                <p><strong>User Name:</strong> {{ $order->register->first_name }} {{ $order->register->last_name }}</p>
                <p><strong>Total Amount:</strong> ₹{{ $order->total_amount }}</p>
                <p><strong>Payment Status:</strong> {{ $order->status }}</p>
            </div>

            @if($order->courier && !empty($order->courier->return_reason))
                <div class="courier-return-reason-section">
                    <div class="return-title"><p><i class="fa-solid fa-rotate-left"></i>Return Order</p></div>
                    <p class="courier-return-reason"><strong>Return Reason:</strong> {{ $order->courier->return_reason }} - Courier returned order</p>
                </div>
            @endif
        </div>

        <div class="update-courier-details-section">
            <h2>{{ $order->courier ? 'Update Courier Details' : 'Assign Courier' }}</h2>
            <hr>
            <hr>

            <form action="{{ $order->courier ? route('update.courier', $order->id) : route('assign.courier', $order->id) }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="courier-name-input">Courier Name:</label>
                    <input type="text" name="courier_name" value="{{ $order->courier->courier_name ?? '' }}" required>
                </div>

                <div class="form-group">
                    <label>Expected Delivery Date:</label>
                    <input type="date" name="expected_delivery" value="{{ $order->courier->expected_delivery ?? '' }}" required>
                </div>

                <button type="submit" id="update-assign-courier" class="btn btn-success">{{ $order->courier ? 'Update Courier' : 'Assign Courier' }}</button>
            </form>
        </div>

        <div class="update-courier-tracking-section">
            @if($order->courier)
            <h2>Update Tracking Status</h2>
            <hr>
            <hr>
            <form action="{{ route('courier.updateTracking', $order->courier->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Tracking Status:</label>
                    <select name="status" required>
                        <option value="Returned" {{ $order->courier->status == 'Returned' ? 'selected' : '' }}>Returned</option>
                        <option value="Shipped" {{ $order->courier->status == 'Shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="In Transit" {{ $order->courier->status == 'In Transit' ? 'selected' : '' }}>In Transit</option>
                        <option value="Out for Delivery" {{ $order->courier->status == 'Out for Delivery' ? 'selected' : '' }}>Out for Delivery</option>
                        <option value="Delivered" {{ $order->courier->status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Tracking</button>
            </form>
            @endif
        </div>
        <div class="assign-delivery-boy-section">
            @if($order->courier && ($order->courier->status == 'Out for Delivery' ||  $order->courier->status == 'Delivered'))
            <h2>Assign Delivery Boy</h2>
            <hr>
            <hr>
            <form action="{{ route('courier.assignDeliveryBoy', $order->courier->id ?? 0) }}" method="POST">
            @csrf
            <div class="form-group">
            <label>Select Delivery Boy:</label>
            <select name="delivery_boy_id" class="form-control" required>
                <option value="">-- Select Delivery Boy --</option>
                @foreach($deliveryBoys as $boy)
                    <option value="{{ $boy->id }}" 
                        {{ $order->courier && $order->courier->delivery_boy_id == $boy->id ? 'selected' : '' }}>
                        {{ $boy->name }} ({{ $boy->email }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary">
            {{ $order->courier && $order->courier->delivery_boy_id ? 'Update Delivery Boy' : 'Assign Delivery Boy' }}
        </button>
        </form>
    </div>
    @if($order->courier && $order->courier->delivery_boy_id)
    <form class="send-otp" action="{{ route('send.otp.both', $order->id) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-primary">Send Order Verification</button>
    </form>
    @endif
    @endif
</div>
</div>
@endsection
