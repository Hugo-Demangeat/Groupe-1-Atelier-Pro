<?php

namespace App\Mail;

use App\Models\Evenement;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $evenement;
    public $participant;
    public $organisateur;

    /**
     * Create a new message instance.
     */
    public function __construct(Evenement $evenement, User $participant, User $organisateur)
    {
        $this->evenement = $evenement;
        $this->participant = $participant;
        $this->organisateur = $organisateur;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvelle réservation pour votre événement : ' . $this->evenement->nomEvenement,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            text: 'emails.reservationMail',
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
