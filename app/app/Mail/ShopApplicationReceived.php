<?php

namespace App\Mail;

use App\Models\ShopApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ShopApplicationReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ShopApplication $application)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->application->email, $this->application->contact_name)],
            subject: 'Nueva solicitud de tienda: '.$this->application->shop_name,
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.shop-application-received');
    }
}
