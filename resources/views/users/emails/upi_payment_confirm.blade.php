<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UPI Payment Confirmed</title>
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

    <p> Thank you for your order with us! We are pleased to inform you that your payment has been successfully processed. Here are the details of your purchase:</p>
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
            <th>Product details:</th>
            <td>{{ $order->product_info }}</td>
        </tr>
        <tr>
            <th>Payment Date:</th>
            <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d F, Y') }}</td>
        </tr>
    </table>

    <p>Your order is now being processed and will be shipped to the following address:
     <b>{{ $order->register->address }}</b></p>

    <p>If you have any questions or need further assistance, feel free to reach out to our customer support team at [Support Email/Phone Number].</p>

    <p>Thank you for shopping with us!</p>

    <p>Best regards,</p>
    <p>FLOURISH GIFTS & MORE</p>
    <p>[Company Contact Information]</p>
</body>
</html>