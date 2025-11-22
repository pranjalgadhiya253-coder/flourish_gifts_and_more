<!DOCTYPE html>
<html>
<head>
    <title>Delivery Assigned</title>
</head>
<style type="text/css">
    
</style>
<body>
    @if (empty($courier->return_reason))
    <h2>New Delivery Assigned</h2>
    <p>Dear {{ $courier->deliveryBoy->name }},</p>
    <p>I hope you're doing well.</p>
    <p>I wanted to inform you that a new order has been assigned to you for delivery. Below are the details:</p>

    <p><strong>Order Details:</strong></p>
    <ul>
        <li>Order Id: #{{ $order->id }}</li>
        <li>Customer Name:{{ $order->register->first_name }} {{ $order->register->last_name }}</li>
        <li>Customer Address: {{ $order->register->address }}</li>
        <li>Customer Phone Number: {{ $order->register->phone }}</li>
        <li>Product: {{ $order->product_info }}</li>
    </ul>

    <p><strong>Your OTP to confirm delivery:</strong></p>
    <b><p style="margin-bottom: 3%;">OTP: {{ $otp }}</p></b>

    <a class="order-delivered" href="{{ route('confirm.delivery', ['order_id' => $order->id, 'otp' => $otp]) }}" style="background-color: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-right: 2%;">
       Confirm Delivery
    </a>
    <a  class="User-unavailable" href="{{ route('order.unavailable', $order->id) }}" 
       style="background-color: #d9534f; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;margin-bottom: 3%;">
       User Not Available
    </a><br>

    <p>Please ensure the order is delivered on time and the customer receives the items in perfect condition. If you encounter any issues or need assistance during the delivery process, don’t hesitate to reach out.</p>

    <p>Thank you for your prompt service!</p>

    <p>Best regards,</p>
    <p>FLOURISH GIFTS & MORE</p>
    <p>[Company Contact Information]</p>

    @else

    <h2>New Delivery Assigned</h2>
    <p>Dear {{ $courier->deliveryBoy->name }},</p>
    <p>I hope you're doing well.</p>
    <p>I would like to assign you the task of picking up a returned order from <b>{{ $order->register->first_name }} {{ $order->register->last_name }}, {{ $order->register->address }}</b> and ensuring it is properly returned to our warehouse. The details of the order are as follows</p>

    <p><strong>Order Details:</strong></p>
    <ul>
        <li>Order Id: #{{ $order->id }}</li>
        <li>Customer Name:{{ $order->register->first_name }} {{ $order->register->last_name }}</li>
        <li>Customer Address: {{ $order->register->address }}</li>
        <li>Customer Phone Number: {{ $order->register->phone }}</li>
        <li>Product: {{ $order->product_info }}</li>
    </ul>

    <p><strong>Once the order is collected, kindly update us with the status and delivery details:</strong></p>
    <b><p style="margin-bottom: 3%;">OTP: {{ $otp }}</p></b>

    <a class="order-delivered" href="{{ route('confirm.delivery', ['order_id' => $order->id, 'otp' => $otp]) }}" style="background-color: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; margin-right: 2%;">
       Retunred Order Received
    </a>
    <a  class="User-unavailable" href="{{ route('order.unavailable', $order->id) }}" 
       style="background-color: #d9534f; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;margin-bottom: 3%;">
       User Not Available
    </a><br>

    <p>If you need any further assistance or have any questions, feel free to reach out to me.</p>

    <p>Thank you for for your cooperation.</p>

    <p>Best regards,</p>
    <p>FLOURISH GIFTS & MORE</p>
    <p>[Company Contact Information]</p>

    @endif
</body>
</html>
