<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UPI Payment Confirmed Process</title>
    <style type="text/css">
        table,tr{
            text-align: left;
        }
        th,td{
            height: 33px;
        }
        th{
            padding-right: 10px;
        }
    </style>
</head>
<body>
    <p> Dear {{ $order->register->first_name }} {{ $order->register->last_name }},</p>

    <p> Thank you for making a payment via UPI for your recent order with us! We are pleased to confirm that your payment has been successfully received.</p>
    <table>
        <tr>
            <th>Order ID:</th>
            <td>{{ $order->id }}</td>
        </tr>
        <tr>
            <th>Payment Amount:</th>
            <td>₹{{ $order->total_amount }}</td>
        </tr>
        <tr>
            <th>Payment Method:</th>
            <td>{{ $order->payment_method }}</td>
        </tr>
        <tr>
            <th>Product details:</th>
            <td>{{ $order->product_info }}</td>
        </tr>
        <tr>
            <th>Payment Date:</th>
            <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d F, Y') }}</td>
        </tr>
    </table>

    <p>Please note that your order is currently being processed, and we aim to confirm it within the next 24 hours. Once your order has been confirmed, you will receive another email with the shipping details and tracking information.</p>

    <p>If you have any questions or need further assistance, please don’t hesitate to contact our customer support team at [Customer Support Email/Phone Number].</p>

    <p>Thank you for choosing FLOURISH GIFTS & MORE. We value your business and appreciate your patience.</p>

    <p>Best regards,</p>
    <p>FLOURISH GIFTS & MORE</p>
    <p>[Company Contact Information]</p>
</body>
</html>