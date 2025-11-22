<!DOCTYPE html>
<html>
<head>
    <title>FLOURISH GIFTS & MORE: Your Order is Scheduled for Pickup</title>
</head>
<body>
    <h2>Return Pickup Update - Order #{{ $order->id }}</h2>
    <p>Dear {{ $order->register->first_name }} {{ $order->register->last_name }},</p>
    <p>We would like to inform you that your returned order for {{ $order->product_info }} is scheduled for pickup. The delivery boy has been assigned to collect the returned item.</p>

    <p>Please ensure that the item is packed and ready for pickup. The delivery boy will be arriving to collect the return. Kindly make sure you or someone else is available to hand over the package. If you are not available at the scheduled pickup time, please contact us to reschedule the pickup at your convenience.</p>

    <p>Upon the pickup, please share the Open Box Delivery Code with the delivery boy. <strong>OTP: {{ $courier->otp }}</strong></p>

    <p><strong>Delivery Personnel Details:</strong></p>
    <ul>
        <li style="margin-bottom: 1%;"><strong>Name:</strong> {{ $courier->deliveryBoy->name }}</li>
        <li><strong>Phone Number:</strong> {{ $courier->deliveryBoy->phone }}</li>
    </ul>

    <p><strong>Pickup Date:</strong> The pickup will take place within the next 2 days. You can expect the delivery boy to come and collect the return by <strong>{{ $courier->expected_delivery }}</strong>.</p>

    <p><strong>Refund Process:</strong> Once the returned item is collected, your payment will be refunded within 48 hours via UPI. Please ensure that your UPI details are up-to-date for a smooth transaction.</p>

    <p>If you have any questions or concerns, please do not hesitate to contact our customer service team.</p>

    <p>Thank you for choosing FLOURISH GIFTS & MORE. We appreciate your business and hope to serve you again soon.</p>
</body>
</html>
