<!DOCTYPE html>
<html>
<head>
    <title>Delivery Assigned</title>
</head>
<style type="text/css">
    ul li{
        margin-bottom: 1%;
    }
</style>
<body>
    <p> Dear {{ $order->register->first_name }} {{ $order->register->last_name }},</p>
    <p>We hope this email finds you well. We are reaching out to inform you that your scheduled delivery could not be completed as planned due to your unavailability.</p>

    <p>We understand that unforeseen circumstances can occur, and we are more than happy to assist you in rescheduling your delivery. To initiate the rescheduling process, kindly contact our customer service team, and they will help you find a suitable time for your delivery.</p>

    <p><strong>How to Reschedule Your Delivery:</strong></p>
    <ul>
        <li><b>Contact Us:</b> Please get in touch with our customer support team at [Customer Service Email] or call us at [Customer Service Phone Number].</li>

        <li><b>Provide Your Details:</b> Ensure you mention your order ID ([#{{$order->id}}]) and any preferred dates or times for your rescheduled delivery.</li>

        <li><b>Confirmation:</b> Our team will confirm the new delivery time as soon as possible.</li>
    </ul>

    <p>We apologize for any inconvenience this may have caused and appreciate your understanding. We look forward to delivering your order at a more convenient time.</p>

    <p>If you have any questions or need further assistance, feel free to reach out to us.</p>

    <p>Thank you for choosing FLOURISH GIFTS & MORE.</p>

    <p>Best regards,</p>
    <p>The FLOURISH GIFTS & MORE Team</p>
</body>
</html>
