<?php

namespace App\Mail;

use App\Models\Ordene;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrdenConfirmadaMail extends Mailable
{
    use Queueable, SerializesModels;

    public $orden;

    public function __construct(Ordene $orden)
    {
        $this->orden = $orden;
    }

    public function build()
    {
        return $this->subject('Confirmación de tu compra')
                    ->markdown('emails.orden.confirmada');
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Orden Confirmada Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.orden.confirmada',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}