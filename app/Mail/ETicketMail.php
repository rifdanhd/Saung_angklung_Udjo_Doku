<?php
namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ETicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        $fromAddress = (string) (config('mail.eticket_from.address') ?: config('mail.from.address'));
        $fromName = (string) (config('mail.eticket_from.name') ?: config('mail.from.name'));

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            subject: '🎵 E-Tiket Saung Angklung Udjo - ' . $this->order->order_code,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.eticket',
            with: ['order' => $this->order],
        );
    }
}
