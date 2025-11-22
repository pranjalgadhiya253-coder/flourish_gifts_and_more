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

    <p>We regret to inform you that your order [Order ID: #{{ $order->id }}] has been canceled due to {{ $order->cancel_reason }}. We apologize for any inconvenience this may have caused.</p>

    <p>If you believe this cancellation was made in error, or if you have any questions or concerns, please feel free to contact our customer support team at [contact information].</p>

    <p>We hope to have the pleasure of serving you again in the future.</p>

    <p>Best regards,</p>
    <p>FLOURISH GIFTS & MORE</p>
    <p>[Company Contact Information]</p>
</body>
</html>