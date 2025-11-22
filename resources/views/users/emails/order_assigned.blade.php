<!DOCTYPE html>
<html>
<head>
    <title>FLOURISH GIFTS & MORE: Your Order is Out for Delivery Today</title>
</head>
<body>
    <h2>Delivery Update - Order #{{ $order->id }}</h2>
    <p>Dear {{ $order->register->first_name }} {{ $order->register->last_name }},</p>
    <p>We would like to inform you that your order for {{ $order->product_info }} is scheduled for delivery today and will arrive by 9:00 PM.</p>

    <p>Upon receiving the package, please ensure to inspect the contents carefully. You will need to share the Open Box Delivery Code <strong>OTP: {{ $courier->otp }}</strong> at the time of delivery.</p>

    <p>Please ensure that you or someone else is available to receive the package.If you are not available at the scheduled delivery time, please contact us to reschedule your order at your convenience.</p>

    <p><strong>Delivery Personnel Details:</strong></p>
    <ul>
        <li style="margin-bottom: 1%;"><strong>Name:</strong> {{ $courier->deliveryBoy->name }}</li>
        <li><strong>Phone Number:</strong> {{ $courier->deliveryBoy->phone }}</li>
    </ul>

    <p>If you have any questions or concerns, please do not hesitate to contact our customer service team.</p>

    <p>Thank you for choosing FLOURISH GIFTS & MORE. We appreciate your business.</p>
</body>
</html>
