@extends('admin.layout.admin-master')

@section('content')
<div class="main-admin-panel-body">
    <div class="page_path">
      <p class="page_path_name">
        <a href="{{route('orders_crud')}}" style="text-decoration: none;color: #666666;">Order Crud</a> <i class="fa-solid fa-angle-right"></i> <a href="{{route('assign_couriers')}}" style="text-decoration: none;color: #666666;">Assign Curiers Table</a> <i class="fa-solid fa-angle-right"></i> Assign Courier System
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

</div>
</div>
@endsection
