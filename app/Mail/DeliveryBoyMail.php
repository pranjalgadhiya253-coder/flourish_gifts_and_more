<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use App\Models\Courier;

class DeliveryBoyMail extends Mailable
{
    use Queueable, SerializesModels;
    public $order;
    public $otp;
    public $courier;

    public function __construct($order, $otp ,$courier)
    {
        $this->order = $order;
        $this->otp = $otp;
        $this->courier = $courier; 
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Delivery Assigned',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'users.emails.delivery_boy',
            with: ['order' => $this->order, 'otp' => $this->order->otp, 'courier' => $this->courier]
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
