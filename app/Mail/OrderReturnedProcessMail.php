<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderReturnedProcessMail extends Mailable
{
    use Queueable, SerializesModels;
    public $order;
    public $courier;

    public function __construct($order,$courier)
    {
        $this->order = $order;
        $this->courier = $courier;  // Pass OTP to the email if needed
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'FLOURISH GIFTS & MORE: Your Order Has Been Returned',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'users.emails.order_returned_process',
            with: [
                'order' => $this->order,
                'courier' => $this->courier,  
            ]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
