<!DOCTYPE html>
    <html>
    <head>
        <title>FLOURISH GIFTS & MORE: Your Order Has Been Returned</title>
    </head>
    <body>
        <h2>Return Order Update - Order #{{ $order->id }}</h2>
        <p>Dear {{ $order->register->first_name }} {{ $order->register->last_name }},</p>
        
        <p>We would like to inform you that your order for {{ $order->product_info }} has been returned successfully. The courier team has received the return request, and the order is now in the return process.</p>

        @if(!empty($order->courier->return_reason))
            <p><strong>Return Reason:</strong> {{ $order->courier->return_reason }}</p>
        @else
            <p><strong>Return Reason:</strong> No specific reason was provided for the return.</p>
        @endif

        <p>The delivery boy will pick up the courier for return within 2 days.</p>

        <p>If you have any questions or concerns regarding your return, or if you'd like to discuss the next steps, please feel free to contact our customer service team.</p>

        <p>Thank you for shopping with FLOURISH GIFTS & MORE. We appreciate your business and hope to serve you again soon.</p>

        <p>If you need any further assistance, please don’t hesitate to get in touch with us.</p>

        <p><strong>Customer Service Contact:</strong></p>
        <ul>
            <li><strong>Email:</strong> support@flourishgifts.com</li>
            <li><strong>Phone:</strong> +1 234-567-890</li>
        </ul>
    </body>
    </html>